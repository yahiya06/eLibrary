<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // 🔹 Admin: Show categories
    public function index()
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        $categories = Category::all();
        return view('admin.admin-category', compact('categories'));
    }

    // 🔹 Store category
    public function store(Request $request)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        $request->validate([
            'name' => 'required|unique:categories'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Category added');
    }

    // 🔹 Edit page
    public function edit($id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        $category = Category::findOrFail($id);
        return view('admin.admin-category-edit', compact('category'));
    }

    // 🔹 Update
    public function update(Request $request, $id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:categories,name,' . $id
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect('/admin/category')->with('success', 'Updated');
    }

    // 🔹 Delete
    public function destroy($id)
    {
        if (!session()->has('admin')) {
            return redirect('/admin/admin-login');
        }

        Category::findOrFail($id)->delete();

        return back()->with('success', 'Deleted');
    }

    // 🔹 USER SIDE
public function userCategories()
{
    $categories = \App\Models\Category::all();
    return view('category', compact('categories')); 
}
}