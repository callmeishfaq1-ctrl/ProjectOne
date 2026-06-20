<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Active Categories uthao
        $categories = Category::where('is_active', true)->take(6)->get();

        // Wo products jo "Featured" mark kiye gaye hain - with images
        $featuredProducts = Product::where('is_featured', true)
                                   ->where('is_active', true)
                                   ->with('images')
                                   ->take(8)
                                   ->get();

        // New Arrivals (Latest Products) - with images
        $newArrivals = Product::where('is_active', true)
                              ->with('images')
                              ->latest()
                              ->take(8)
                              ->get();

        // Trending Products - with images for main slider
        $trendingProducts = Product::where('is_trending', true)
                                   ->where('is_active', true)
                                   ->with('images')
                                   ->take(6)
                                   ->get();

        return view('welcome', compact('categories', 'featuredProducts', 'newArrivals', 'trendingProducts'));
    }
    // ... Upar wale functions wese hi rahenge ...

    // 1. My Orders Page
    public function myOrders()
    {
        // Sirf us user ke orders lao jo abhi login hai
        $orders = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('my_orders', compact('orders'));
    }

    // 2. Order Details (Agar user specific order dekhna chahe)
    public function viewOrder($id)
    {
        $order = \App\Models\Order::where('user_id', \Illuminate\Support\Facades\Auth::id())
                        ->where('id', $id)
                        ->with('items')
                        ->firstOrFail();

        return view('view_order', compact('order'));
    }
}