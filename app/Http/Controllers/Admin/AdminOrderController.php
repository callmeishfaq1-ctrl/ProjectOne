<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    // 1. Show All Orders (List)
    public function index()
    {
        // Saare orders uthao (Latest pehle) aur Pagination lagao
        $orders = Order::latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // 2. Show Single Order Details
    public function viewOrder($id)
    {
        // Order ko dhoondo uske 'items' aur 'product' details ke sath
        $order = Order::where('id', $id)->with('items.product')->first();
        return view('admin.orders.view', compact('order'));
    }
}