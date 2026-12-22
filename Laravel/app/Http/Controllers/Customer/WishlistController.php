<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index()
    {
        $perPage = 8;
        $currentPage = request()->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;

        // Fetch products
        if (Auth::check()) {
            $userWishlist = DB::table('wishlist_items as w')->where('user_id',Auth::id());
            $products = $userWishlist
                ->join('products as p', 'w.product_id', '=', 'p.id')
                ->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
                ->select(
                    'p.id',
                    'p.subcategory_id',
                    's.category_id',
                    'p.product_name',
                    'p.description',
                    'p.price',
                    'p.stock_quantity',
                    'p.image_url',
                    'p.ratings',
                    'p.previews'
                )->skip($offset)->take($perPage)
            ->get();

            // Fetch total count
            $totalProducts = (clone $userWishlist)->count();
        }else{
            $pdtIDs = session()->get('wishlist', []);
            $products = [];

            foreach ($pdtIDs as $id){
                $product = DB::table('products as p')->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
                    ->where('p.id', $id)
                    ->select(
                        'p.id',
                        'p.subcategory_id',
                        's.category_id',
                        'p.product_name',
                        'p.description',
                        'p.price',
                        'p.stock_quantity',
                        'p.image_url',
                        'p.ratings',
                        'p.previews'
                    )->first();

                if($product){
                    $products[] = $product;
                }
            }

            $totalProducts = count($products);
        }
        
        // Calculate total pages
        $totalPages = ceil($totalProducts / $perPage);

        // Calculate pagination range
        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);

        if ($currentPage <= 2) {
            $endPage = min(5, $totalPages);
        }
        if ($currentPage >= $totalPages - 1) {
            $startPage = max(1, $totalPages - 4);
        }
        // Pass data to view
        return view('customer.wishlist', [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'startPage' => $startPage,
            'endPage' => $endPage,
        ]);
    }

    public function toggle(int $productId)  
    {
        abort_unless(DB::table('products')->where('id', $productId)->exists(), 404);
    
        if (Auth::check()) {
            $items = DB::table('wishlist_items')
                ->where('user_id', Auth::id())
                ->where('product_id', $productId);
    
            if ($items->exists()) {
                $items->delete();
            } else {
                DB::table('wishlist_items')->insertOrIgnore([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } else {
            $ids = collect(session('wishlist', []))
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
    
            $ids = $ids->contains($productId)
                ? $ids->reject(fn ($id) => $id === $productId)->values()
                : $ids->prepend($productId)->unique()->values();
    
            session(['wishlist' => $ids->all()]);
        }
    
        return back();
    }
}
