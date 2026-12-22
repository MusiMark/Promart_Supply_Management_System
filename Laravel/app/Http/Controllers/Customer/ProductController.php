<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Category $category, SubCategory $sub_category){
        abort_if($sub_category->category_id !== $category->id,404);

        $products = $sub_category->products()->paginate(8);

        return view('customer.products', [
            'products' => $products,
            'sub_category' => $sub_category->sub_category,
            'category' =>  $category->category,
        ]);
    }

    public function index2(Category $category){
        $products = $category->products()->paginate(8);

        // Pass data to view
        return view('customer.products', [
            'products' => $products,
            'category' =>  $category->category,
        ]);
    }

    public function productDetails(Category $category, SubCategory $sub_category, Product $product){
    
        abort_if($sub_category->category_id !== $category->id || $product->subcategory_id !== $sub_category->id, 404);
        
        $productImages = $product->images()->pluck('url');

        $relatedProducts = Product::with('subCategory')
            ->where('subcategory_id', $sub_category->id)
            ->where('id', '<>', $product->id)
            ->orderByDesc('ratings')
            ->limit(4)
            ->get()
        ;
        
        //Save recent products
        $recentIds = collect(session()->get('recently_viewed', []))
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === (int) $product->id)
            ->prepend((int) $product->id)
            ->unique()
            ->take(10)
            ->values();
        
        session()->put(['recently_viewed' => $recentIds->all()]);
        

        //Checking wishlist
        if (Auth::check()) {
            $exists = DB::table('wishlist_items as w')
            ->where('product_id',$product->id)
            ->where('user_id',Auth::id())
            ->exists();
        }else {
            $exists = collect(session('wishlist', []))->contains((int) $product->id);
        }
        
        return view('customer.product-details' , [
            'product' => $product,
            'sub_category' => $sub_category->sub_category,
            'category' =>  $category->category,
            'productImages' => $productImages,
            'relatedProducts' => $relatedProducts,
            'wishlist_bool' => $exists
        ]);
    }

    public function search(Request $request)
    {
        $term = trim($request->input('q', ''));
        $perPage = 8;
        $currentPage = (int) $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;

        $categoryId = DB::table('categories')
            ->whereRaw('LOWER(category) = ?', [Str::lower($term)])
            ->value('id');

        $subCategoryId = DB::table('sub_categories')
            ->whereRaw('LOWER(sub_category) = ?', [Str::lower($term)])
            ->value('id');

        $base = DB::table('products as p')
            ->join('sub_categories as s', 'p.subcategory_id', '=', 's.id')
            ->join('categories as c', 's.category_id', '=', 'c.id')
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
            );

        if (!empty($categoryId)) {
            $base->where('s.category_id', $categoryId);
        } elseif (!empty($subCategoryId)) {
            $base->where('p.subcategory_id', $subCategoryId);
        } elseif ($term !== '') {
            $base->where('p.product_name', 'LIKE', "%{$term}%");
        } else {
            $base->whereRaw('1 = 0');
        }

        // IMPORTANT: count BEFORE applying skip/take
        $totalProducts = (clone $base)->count();
        $totalPages = max(1, (int) ceil($totalProducts / $perPage));

        // get only the page items
        $products = (clone $base)->orderBy('p.product_name')->skip($offset)->take($perPage)->get();

        // Pagination range logic (same as before)
        $startPage = max(1, $currentPage - 2);
        $endPage = min($totalPages, $currentPage + 2);

        if ($currentPage <= 2) {
            $endPage = min(5, $totalPages);
        }
        if ($currentPage >= $totalPages - 1) {
            $startPage = max(1, $totalPages - 4);
        }

        return view('customer.search', [
            'products' => $products,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'startPage' => $startPage,
            'endPage' => $endPage,
            'searchTerm' => $term,
        ]);
    }


    public function autocomplete(Request $request)
    {
        $term = trim($request->get('term', ''));
        if ($term === '') {
            return response()->json([]);
        }

        $limitPerType = 6;
        $like = '%' . $term . '%';

        $results = [];

        // 1) Categories (partial match)
        $cats = DB::table('categories')
            ->where('category', 'LIKE', $like)
            ->limit($limitPerType)
            ->pluck('category', 'id'); // [id => category_name]

        foreach ($cats as $id => $name) {
            $results[] = [
                'label' => $name,
                'type' => 'category',
                // search route will receive q param => category name
                'url' => route('products.search', ['q' => $name]),
            ];
        }

        // 2) Subcategories (partial match)
        $subs = DB::table('sub_categories')
            ->where('sub_category', 'LIKE', $like)
            ->limit($limitPerType)
            ->pluck('sub_category', 'id');

        foreach ($subs as $id => $name) {
            $results[] = [
                'label' => $name,
                'type' => 'subcategory',
                'url' => route('products.search', ['q' => $name]),
            ];
        }

        // 3) Products (partial match)
        $products = DB::table('products as p')
            ->where('p.product_name', 'LIKE', $like)
            ->select('p.id', 'p.product_name')
            ->limit(10)
            ->get();

        foreach ($products as $p) {
            // if you have a product detail route, generate it here. Replace 'products.show' if needed.
            // If you don't have a product detail route, omit url and we'll fill input + submit search.
            $productUrl = null;
            try {
                $productUrl = route('products.show', ['id' => $p->id]); // change route name as needed
            } catch (\Exception $e) {
                $productUrl = null;
            }

            $results[] = [
                'label' => $p->product_name,
                'type' => 'product',
                'id' => $p->id,
                'url' => $productUrl,
            ];
        }

        // Return JSON
        return response()->json($results);
    }
}