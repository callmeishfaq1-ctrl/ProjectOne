<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
    // 1. Wishlist Page Dikhao
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        // IDs se products database se fetch karein
        $products = Product::whereIn('id', array_keys($wishlist))->get();
        return view('wishlist', compact('products'));
    }

    // 2. Add to Wishlist
    public function add($id)
    {
        $wishlist = session()->get('wishlist', []);

        // Agar pehle se nahi hai to add karo
        if(!isset($wishlist[$id])) {
            $wishlist[$id] = [
                "id" => $id,
                "added_on" => now()
            ];
            session()->put('wishlist', $wishlist);
            return redirect()->back()->with('success', 'Product added to wishlist!');
        }

        return redirect()->back()->with('error', 'Product already in wishlist!');
    }

    // 3. Remove from Wishlist
    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);
        
        if(isset($wishlist[$id])) {
            unset($wishlist[$id]);
            session()->put('wishlist', $wishlist);
        }

        return redirect()->back()->with('success', 'Removed from wishlist!');
    }
}