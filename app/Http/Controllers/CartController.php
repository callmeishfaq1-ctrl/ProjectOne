<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // View cart page
  public function index()
{
    $cart = session()->get('cart', []);
    
    // Calculate totals
    $subtotal = 0;
    foreach($cart as $id => $details) {
        $subtotal += $details['price'] * $details['quantity'];
    }
    
    // UK VAT calculation (20%)
    $vat = $subtotal * 0.20;
    
    // UK shipping costs
    $shipping = $this->calculateUKShipping($subtotal);
    
    // ADD THIS: Discount calculation
    $discount = 0;
    if (session()->has('discount_code') && session('discount_code') === 'WELCOME10') {
        $discount = $subtotal * 0.10;
    }
    
    // Grand total
    $grandTotal = $subtotal + $vat + $shipping - $discount;
    
    return view('view_cart', compact('cart', 'subtotal', 'vat', 'shipping', 'grandTotal', 'discount'));
}

    // Add item to cart
    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // CHECK: Validate product is in stock
        if (!$product->in_stock || $product->stock_quantity <= 0) {
            return redirect()->back()->with('error', 'This product is out of stock!');
        }
        
        $cart = session()->get('cart', []);
        $newQuantity = 1;
        
        if(isset($cart[$id])) {
            $newQuantity = $cart[$id]['quantity'] + 1;
        }
        
        // CHECK: Validate requested quantity doesn't exceed stock
        if ($newQuantity > $product->stock_quantity) {
            return redirect()->back()->with('error', 'Not enough stock available! Only ' . $product->stock_quantity . ' items in stock.');
        }
        
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Get first product image
            $mainImage = $product->images()->first();
            $image = $mainImage ? $mainImage->image_path : ($product->image ?? 'default.jpg');
            
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $image,
                "product_id" => $product->id
            ];
        }
        
        session()->put('cart', $cart);
        
        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Update cart quantity
    public function update(Request $request)
    {
        if($request->id && $request->quantity){
            $cart = session()->get('cart');
            $product = Product::findOrFail($request->id);
            
            // CHECK: Validate quantity is positive
            $newQuantity = intval($request->quantity);
            if ($newQuantity < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Quantity must be at least 1'
                ]);
            }
            
            // CHECK: Validate quantity doesn't exceed stock
            if ($newQuantity > $product->stock_quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock! Only ' . $product->stock_quantity . ' available'
                ]);
            }
            
            if(isset($cart[$request->id])) {
                $cart[$request->id]["quantity"] = $newQuantity;
                session()->put('cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Cart updated successfully'
                ]);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart'
        ]);
    }

    // Remove item from cart
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Product removed from cart'
                ]);
            }
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Product not found in cart'
        ]);
    }

    // Clear entire cart
    public function clear()
    {
        session()->forget('cart');
        
        return redirect()->route('cart')
            ->with('success', 'Cart cleared successfully');
    }

    // Get cart count (for navbar AJAX)
    public function getCartCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        
        foreach($cart as $item) {
            $count += $item['quantity'];
        }
        
        return response()->json(['count' => $count]);
    }

    // Get cart total (for navbar/mini cart AJAX)
    public function getCartTotal()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return response()->json(['total' => '£' . number_format($total, 2)]);
    }

    // Calculate UK shipping costs
    private function calculateUKShipping($subtotal)
    {
        // Free shipping for orders over £50
        if ($subtotal >= 50) {
            return 0;
        }
        
        // Standard UK shipping rates
        if ($subtotal < 20) {
            return 3.99;
        } elseif ($subtotal < 50) {
            return 2.99;
        }
        
        return 0;
    }
}