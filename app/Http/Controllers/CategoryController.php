<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // DISPLAY ALL CATEGORIES
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', ['categories' => $categories]);
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('categories.create');
    }

    // STORE CATEGORY
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);
        return redirect('/categories')->with('success', 'Category created successfully!');
    }

    // EDIT CATEGORY
    public function edit(Category $category)
    {
        return view('categories.edit', ['category' => $category]);
    }

    // UPDATE CATEGORY
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        return redirect('/categories')->with('success', 'Category updated successfully!');
    }

    // DELETE CATEGORY
    public function destroy(Category $category)
    {
        $category->delete();
        return redirect('/categories')->with('success', 'Category deleted successfully!');
    }
}
