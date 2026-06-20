<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 
use App\Models\Category;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        // 1. Query Start Karein with images relationship
        $query = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])->where('is_active', true);

        // 2. Search Logic Check Karein
        if ($request->has('search') && $request->search != null) {
            $searchTerm = $request->search;
            
            // Naam ya Description mein dhoondo
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('short_description', 'LIKE', "%{$searchTerm}%");
            });
        }

        // 3. Category Filter Check Karein
        if ($request->has('category') && $request->category != null) {
            $category = $request->category;
            $query->whereHas('category', function($q) use ($category) {
                $q->where('name', ucfirst($category));
            });
        }

        // 4. Products Fetch Karein (Pagination ke sath)
        $products = $query->latest()->paginate(9); 
    
        // 5. Categories bhi uthao (Sidebar ke liye)
        $categories = Category::withCount('products')->get(); 
    
        return view('shop', compact('products', 'categories'));
    }
    

    public function show($id)
    {
        // Load product with gallery images and category
        $product = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->with('category')
        ->findOrFail($id);
        
        // Get related products
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->with(['images' => function($query) {
                $query->orderBy('is_main', 'desc')
                      ->orderBy('sort_order', 'asc');
            }])
            ->limit(4)
            ->get();

        // Product detail page par bhi categories dikhani hain to yahan bhi add karein
        $categories = Category::withCount('products')->get();

        return view('product_details', compact('product', 'categories', 'relatedProducts'));
    }

    // 1. GARDENING PAGE LOGIC (formerly women)
    public function gardeningPage()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->whereHas('category', function($q){
            // Change from 'Women' to 'Gardening'
            $q->where('name', 'Gardening')
              ->orWhereHas('parent', function($p){
                  $p->where('name', 'Gardening');
              });
        })->where('is_active', true)->get();

        return view('gardening', compact('products'));
    }

    // 2. HOUSEHOLD PAGE LOGIC (formerly men)
    public function householdPage()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->whereHas('category', function($q){
            // Change from 'Men' to 'Household'
            $q->where('name', 'Household')
              ->orWhereHas('parent', function($p){
                  $p->where('name', 'Household');
              });
        })->where('is_active', true)->get();

        return view('household', compact('products'));
    }

    // 3. KIDS PAGE LOGIC (unchanged)
    public function kidsPage()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->whereHas('category', function($q){
            $q->where('name', 'Kids')
              ->orWhereHas('parent', function($p){
                  $p->where('name', 'Kids');
              });
        })->where('is_active', true)->get();

        return view('kids', compact('products'));
    }
    
    // 4. Dynamic Category Route Method (if you have category/{slug} route)
    public function categoryProducts($slug)
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->whereHas('category', function($q) use ($slug) {
            $q->where('slug', $slug);
        })->where('is_active', true)->get();
        
        return view('category.show', compact('products', 'slug'));
    }

    // 5. New Arrivals Page
    public function newArrivals()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->where('is_active', true)
        ->orderBy('created_at', 'desc')
        ->limit(20)
        ->get();

        return view('shop.new-arrivals', compact('products'));
    }

    // 6. Best Sales Page
    public function bestSales()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->where('is_active', true)
        ->where('is_featured', true)
        ->inRandomOrder()
        ->limit(20)
        ->get();

        return view('shop.best-sales', compact('products'));
    }

    // 7. Trending Products Page
    public function trending()
    {
        $products = Product::with(['images' => function($query) {
            $query->orderBy('is_main', 'desc')
                  ->orderBy('sort_order', 'asc');
        }])
        ->where('is_active', true)
        ->where('quantity', '>', 0)
        ->inRandomOrder()
        ->limit(20)
        ->get();

        return view('shop.trending', compact('products'));
    }
}