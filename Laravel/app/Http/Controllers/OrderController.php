<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Functions\Randomizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('order as o')
            ->where('o.user_id', Auth::user()->id)
            ->select(
                'o.id',
                'o.status',
                'o.amount',
                'o.delivery_date',
                'o.payment_method',
                'o.shipping_address',
                'o.created_at',
                'o.updated_at'
            )
            ->selectSub(
                DB::table('order_details as od')
                    ->selectRaw('COALESCE(SUM(od.quantity), 0)')
                    ->whereColumn('od.order_id', 'o.id'),
                'items_count'
            )
            ->orderByDesc('o.created_at')
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    public function show(string $orderId)
    {
        $order = DB::table('order')
            ->where('id', $orderId)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        $items = DB::table('order_details as od')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
            ->where('od.order_id', $order->id)
            ->select(
                'p.id',
                'p.product_name',
                'p.subcategory_id',
                's.category_id',
                'p.image_url',
                'od.product_id',
                'od.quantity',
                'od.price'
            )
            ->get();

        return view('customer.orders.show', compact('order', 'items'));
    }

    public function cancelOrder(string $id)
    {   

        $order = Auth::user()->orders()->findOrFail($id);
        
        if(in_array($order->status, ['pending', 'processing'], true)){
            $order->update([
                'status' => 'cancelled',
            ]);

            return back()->with('toast', [
                'type' => 'success',
                'message' => 'Order canceled!'
            ]);
        }
        return back()->with('toast', [
            'type' => 'error',
            'message' => 'Only Pending & Processing orders can be cancelled!'
        ]);
    }

    public function reOrder(string $id)
    {
        $order = Auth::user()->orders()->findOrFail($id);

        if(!in_array($order->status, ['pending', 'processing'], true)){

            $id = DB::transaction( function () use ($order){
                $newOrder = $order->replicate();
                $newOrder->status = 'pending';
                $newOrder->id = Randomizer::generateID('ORD');
                $newOrder->save();
                
                foreach ($order->items as $item) {
                    $newOrder->items()->create([
                        'product_id' => $item->product_id,
                        'quantity'   => $item->quantity,
                        'price'      => $item->price, 
                    ]);
                }

                return $newOrder->id;
            });

            return back()->with('toast', [
                'type' => 'success',
                'message' => "Order {$id} recreated"
            ]);            
        }

        return back()->with('toast', [
            'type' => 'error',
            'message' => 'Error reordering!'
        ]);

    }


    public function confirmation(string $orderId)
    {
        $order = DB::table('order')
            ->where('id', $orderId)
            ->where('user_id', Auth::user()->id)
            ->firstOrFail();

        $items = DB::table('order_details as od')
            ->join('products as p', 'p.id', '=', 'od.product_id')
            ->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
            ->where('od.order_id', $order->id)
            ->select(
                'p.id',
                'p.product_name',
                'p.subcategory_id',
                's.category_id',
                'p.image_url',
                'od.product_id',
                'od.quantity',
                'od.price'
            )
            ->get();

        return view('customer.orders.confirmation', compact('order', 'items'));
    }
}