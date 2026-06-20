<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // 1. LIST (GET): Saari Categories dikhao
    public function index()
    {
        $categories = Category::with('parent')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    // 2. CREATE FORM (GET): Naya form dikhao
    public function create()
    {
        // Dropdown ke liye sirf Main Categories (Men, Women) chahiye
        $mainCategories = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('mainCategories'));
    }

    // 3. STORE (POST): Database mein save karo
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Saving logic
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name), // Name se URL banao
            'parent_id' => $request->parent_id,  // Agar sub-category hai
            'is_active' => true
        ]);

        // Wapis List par bhejo
        return redirect()->route('admin.categories.index')->with('success', 'Category Created Successfully!');
    }

    // 4. DELETE (DELETE): Delete karo
   // 1. EDIT FORM DIKHAO
   public function edit($id)
   {
       $category = Category::findOrFail($id);
       $mainCategories = Category::whereNull('parent_id')->where('id', '!=', $id)->get(); // Khud ko parent na bana le isliye check lagaya
       return view('admin.categories.edit', compact('category', 'mainCategories'));
   }

   // 2. DATABASE UPDATE KARO
   public function update(Request $request, $id)
   {
       $request->validate([
           'name' => 'required',
       ]);

       $category = Category::findOrFail($id);
       $category->update([
           'name' => $request->name,
           'parent_id' => $request->parent_id,
       ]);

       return redirect()->route('admin.categories.index')->with('success', 'Category Updated Successfully');
   }

   // 3. DELETE KARO
   public function destroy($id)
   {
       $category = Category::findOrFail($id);
       $category->delete();
       return redirect()->back()->with('success', 'Category Deleted Successfully');
   }
    
}