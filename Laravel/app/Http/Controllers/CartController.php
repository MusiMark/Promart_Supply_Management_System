<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Functions\Randomizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    /**
     * Display the contents of the customer's shopping cart.
     */
    public function index(){
        $cart = session()->get('cart', []);
        $cartlist = [];

        $recentIds = collect(session()->get('recently_viewed', []));
        $previousIds = $recentIds->slice(1, 4)->all();
        $recentlyViewed = collect();

        foreach ($cart as $list) {
            $value = $list['product_id'];
            $product = DB::table('products as p')->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
            ->where('p.id', $value)
            ->select(
                'p.id',
                'p.subcategory_id',
                's.category_id',
                'p.product_name',
                'p.description',
                'p.price',
                'p.stock_quatity',
                'p.image_url',
                'p.ratings',
                'p.previews'
            )->first();

        if ($product) {
            $product->quantity = $list['quantity'];

            $cartlist[] = $product;
        }
        }

        if ($previousIds !== []) {
            $recentlyViewed = DB::table('products as p')
                ->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
                ->whereIn('p.id', $previousIds)
                ->select(
                    'p.id',
                    'p.product_name',
                    'p.price',
                    'p.image_url',
                    's.id as subcategory_id',
                    's.category_id'
                )
                ->get()
                ->sortBy(fn ($item) =>
                    array_search((int) $item->id, $previousIds, true)
                )
                ->values();
        }
        //session()->put('cart', []);
        //dd($cart);
        //dd($cartlist);
        return view('customer.cart' , [
            'cartitems' => $cartlist,
            'recentlyViewed' => $recentlyViewed
        ]);
    }

    /**
     * Add products to the cart session
     */
    public function add(Request $request){
        $productId = $request->product_id;
        $productQuantity = $request->quantity ?? 1;

        $cart = session()->get('cart', []);

        $cart[$productId] = [
            'product_id' => $productId,
            'quantity' => $productQuantity,
        ];

        session()->put('cart', $cart);
        $json = [
            'success'=> true,
            'message' => '',
            'type' => 'success',
            'toastNotification' => 'Product Added!!!',
        ];

        return response()->json($json);
    }

    /**
     * Updates the quantity of products in the cart
     */
    public function update(Request $request){

        if ($request->item_id && $request->quantity) {
            $cart = session()->get('cart');
             
            if (isset($cart[$request->item_id])) {
                $cart[$request->item_id]['quantity'] = $request->quantity;
                session()->put('cart', $cart);
                return response()->json(['success'=> true]);
            }

            return response()->json([
                'success'=> false,
                'message'=> 'Item Not in Cart',
            ]);
           
        }        
    }

    /**
     * Removes items from the cart
     */
    public function remove(Request $request){
        $cart = session()->get('cart');

        if (isset($cart[$request->item_id])) {
            unset($cart[$request->item_id]);
            session()->put('cart', $cart);
        }

        return response()->json(['success' => true]);
    }
    
    /**
     * Get the number of items in the cart
     */
    public function cartCount(){
        return response()->json(['count' => count(session('cart', []))]);
    }

    /**
     * Display the checkout page
     */
    public function checkoutIndex(Request $request)
    {
        $cart = session()->get('cart', []);
        if ($cart === []) {
            return redirect()->route('cart')->withErrors([
                'cart' => 'Your cart is empty.',
            ]);
        }

        $customer = $request->user()->customer;

        $paymentRef = $request->user()->paymentPreference?->defaultPaymentMethod;

        return view('customer.checkout',array_merge(
            $this->buildCartSummary($cart),
            [
                'primaryAddress' => $customer?->primaryAddress,
                'contact' => $customer?->phone,
                'paymentRef' => $paymentRef,
            ],
        ));
    }

    /**
     * Rebuild prices from the database for both checkout display and order placement.
     */
    private function buildCartSummary(array $cart): array
    {
        $productIds = collect($cart)
            ->pluck('product_id')
            ->filter()
            ->unique()
            ->values();

        if ($productIds->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your cart contains no valid products.',
            ]);
        }

        $products = DB::table('products')
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        $cartItems = [];
        $orderItems = [];
        $subtotal = 0;

        foreach ($cart as $cartItem) {
            $productId = $cartItem['product_id'] ?? null;
            $product = $productId ? $products->get($productId) : null;
            $quantity = filter_var(
                $cartItem['quantity'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (! $product || $quantity === false || $quantity < 1) {
                throw ValidationException::withMessages([
                    'cart' => 'Your cart contains an invalid item. Please review it and try again.',
                ]);
            }

            if ($quantity > $product->stock_quatity) {
                throw ValidationException::withMessages([
                    'cart' => "{$product->product_name} does not have enough stock.",
                ]);
            }

            $price = (float) $product->price;
            $product->quantity = $quantity;
            $cartItems[] = $product;
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
            ];
            $subtotal += $price * $quantity;
        }

        $shipping = 0;
        $tax = round($subtotal * 0.06, 2);
        $discount = 0;
        $total = round($subtotal + $shipping + $tax - $discount, 2);

        return compact(
            'cartItems',
            'orderItems',
            'subtotal',
            'shipping',
            'tax',
            'discount',
            'total'
        );
    }

    /**
     * Validate billing info and choosing payment option
     */
    public function checkoutProcess(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'zip' => ['nullable', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(['cash_on_delivery'])],
        ]);

        $user = $request->user();
        $preference = $user->paymentPreference;

        if ($preference && ! $preference->cash_on_delivery_enabled) {
            throw ValidationException::withMessages([
                'payment_method' => 'Cash on delivery is not available.',
            ]);
        }

        $cart = session('cart', []);
        $summary = $this->buildCartSummary($cart);

        $shippingAddress = implode(', ', array_filter([
            $validated['address'],
            $validated['city'],
            $validated['state'] ?? null,
            $validated['zip'] ?? null,
            $validated['country'],
        ]));

        $order = DB::transaction(function () use (
            $user,
            $summary,
            $shippingAddress,
        ) {
            $order = Order::create([
                'id' => Randomizer::generateID('ORD'),
                'user_id' => $user->id,
                'status' => 'pending',
                'amount' => $summary['total'],
                'payment_method' => 'cash_on_delivery',
                'shipping_address' => $shippingAddress,
            ]);

            foreach ($summary['orderItems'] as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.confirm',$order->id);
    }
}
