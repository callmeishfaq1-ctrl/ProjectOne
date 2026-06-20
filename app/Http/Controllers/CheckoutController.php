<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Show checkout page
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        // Pre-fill user data if logged in
        $user = Auth::user();
        $userData = [];
        
        if ($user) {
            $nameParts = explode(' ', $user->name, 2);
            $userData = [
                'first_name' => $nameParts[0] ?? '',
                'last_name' => $nameParts[1] ?? '',
                'email' => $user->email,
                'phone' => $user->phone ?? '',
                'address_line1' => $user->address ?? '',
                'city' => $user->city ?? '',
                'postal_code' => $user->postcode ?? '', // ← CHANGED to postal_code
            ];
        }

        return view('checkout', compact('userData'));
    }

    // Process order
    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:100',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'county' => 'nullable|string|max:100',
            'postal_code' => 'required|string|max:20', // ← CHANGED to postal_code
            'country' => 'required|string|max:50',
            'payment_method' => 'required|in:card,paypal,cash',
            'delivery_method' => 'required|in:standard,express,next_day',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session()->get('cart', []);
        
        if(empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        DB::beginTransaction();

        try {
            // Calculate totals
            $subtotal = 0;
            foreach($cart as $id => $details) {
                $product = Product::find($id);
                if (!$product) {
                    throw new \Exception("Product no longer available");
                }
                
                // CHECK: Validate product is in stock and quantity available
                if (!$product->in_stock || $product->stock_quantity <= 0) {
                    throw new \Exception("{$product->name} is out of stock!");
                }
                
                if ($details['quantity'] > $product->stock_quantity) {
                    throw new \Exception("Not enough stock for {$product->name}. Only {$product->stock_quantity} available, but you have {$details['quantity']} in cart.");
                }
                
                $subtotal += $details['price'] * $details['quantity'];
            }
            
            // UK VAT (20%)
            $vat = $subtotal * 0.20;
            
            // Shipping costs
            $shipping = 0;
            if ($subtotal < 50) {
                $shipping = $subtotal < 20 ? 3.99 : 2.99;
            }
            
            // Add extra for express/next day
            if ($request->delivery_method == 'express') {
                $shipping += 2.99;
            } elseif ($request->delivery_method == 'next_day') {
                $shipping += 5.99;
            }
            
            // Discount
            $discount = 0;
            if (Session::has('discount_code') && Session::get('discount_code') === 'WELCOME10') {
                $discount = $subtotal * 0.10;
            }
            
            $grandTotal = $subtotal + $vat + $shipping - $discount;
            
            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(uniqid());
            
            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                
                // Customer info
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                
                // Address
                'address_line1' => $request->address_line1,
                'address_line2' => $request->address_line2,
                'city' => $request->city,
                'county' => $request->county,
                'postal_code' => strtoupper($request->postal_code), // ← CHANGED to $request->postal_code
                'country' => $request->country,
                
                // Totals
                'total_amount' => $subtotal,
                'shipping_cost' => $shipping,
                'tax' => $vat,
                'tax_rate' => 20,
                'discount' => $discount,
                'grand_total' => $grandTotal,
                'currency' => 'GBP',
                
                // Payment
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                
                // Delivery
                'delivery_method' => $request->delivery_method,
                
                // Order status
                'status' => 'pending',
                'notes' => $request->notes,
            ]);

            // Create order items
            foreach($cart as $id => $details) {
                $product = Product::find($id);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'product_name' => $details['name'],
                    'price' => $details['price'],
                    'quantity' => $details['quantity'],
                    'total' => $details['price'] * $details['quantity'],
                ]);
                
                // Update stock - use stock_quantity field
                $product->decrement('stock_quantity', $details['quantity']);
            }

            // Clear cart
            Session::forget('cart');

            DB::commit();

            return redirect()->route('thankyou')
                ->with('success', 'Order placed successfully!')
                ->with('order_id', $order->id)
                ->with('order_number', $orderNumber)
                ->with('grand_total', '£' . number_format($grandTotal, 2));

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->route('checkout')
                ->with('error', 'Order failed: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Thank you page
    public function thankyou()
    {
        if (!Session::has('success')) {
            return redirect()->route('shop');
        }
        
        $orderId = Session::get('order_id');
        $orderNumber = Session::get('order_number');
        $grandTotal = Session::get('grand_total');
        
        return view('thankyou', compact('orderId', 'orderNumber', 'grandTotal'));
    }
}