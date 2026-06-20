<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // 1. LIST: Saare Products dikhao
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    // 2. CREATE FORM: Naya Product add karne ka page
    public function create()
    {
        // Dropdown ke liye Categories chahiye (Parent + Children)
        $categories = Category::with('children')->whereNull('parent_id')->get();
        
        return view('admin.products.create', compact('categories'));
    }

    // 3. STORE: Database mein save karo
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
        ]);

        // Image Upload Logic
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Slug & SKU Generation
        $slug = Str::slug($request->name) . '-' . time();
        $sku = 'SKU-' . mt_rand(100000, 999999);

        // Create Product
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $slug,
            'sku' => $sku,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'image' => $imagePath,
            'stock_quantity' => $request->stock_quantity ?? 100,
            'in_stock' => true,
            'is_active' => true,
            'is_featured' => $request->has('is_featured'),
            'is_trending' => $request->has('is_trending'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product Uploaded Successfully!');
    }

    // 4. EDIT FORM (Yeh Naya Hai)
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        
        // Categories bhi bhejo taake dropdown mein select kar sakein
        $categories = Category::with('children')->whereNull('parent_id')->get();
        
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 5. UPDATE LOGIC (Yeh Naya Hai)
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validation (Image optional hai update mein)
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|max:2048', 
        ]);

        // Data prepare karo
        $data = [
            'name' => $request->name,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'description' => $request->description,
            'is_featured' => $request->has('is_featured'),
            'is_trending' => $request->has('is_trending'),
        ];

        // Agar nayi image upload hui hai
        if ($request->hasFile('image')) {
            // 1. Purani image delete karo
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // 2. Nayi image save karo
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Database Update
        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product Updated Successfully!');
    }

    // 6. DELETE
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Agar purani image hai to delete karo
        if($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        return redirect()->back()->with('success', 'Product Deleted!');
    }
}