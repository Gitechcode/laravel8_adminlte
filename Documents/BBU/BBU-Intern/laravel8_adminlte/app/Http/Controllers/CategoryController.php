<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $categories = Category::orderBy('id', 'desc')->paginate(10);
        if ($request->ajax()) {
            return view('categories pagination', compact ('categories'))->render ();
        }
        return view('categories.index', compact('categories'));
    }

    // Create Category Form
    public function createForm(Request $request)
    {
        return view('categories.create');
    }

    // Store Category Form data
    public function createFormInsert(Request $request)
    {
        // Form validation
        $this->validate($request, [
            'category_name' => 'required|unique:categories',
        ]);

        // Store data in database
        Category::create($request->all());

        return back()->with('success', 'Category created successfully.');
    }

    public function editItemGet($id)
    {
        $oneItem = Category::findOrFail($id);
        return view('categories.update', ['oneItem' => $oneItem]);
    }

    public function update($id, Request $request)
    {
        // Form validation
        $this->validate($request, [
            'category_name' => 'required|unique:categories,category_name,' . $id,
        ]);

        // Update data in database
        $category = Category::findOrFail($id);
        $category->update($request->all());

        return back()->with('success', 'Category updated successfully.');
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        return redirect('categories/list')->with('success', 'Category deleted successfully.');
    }

    // Store method (for routes)
    public function store(Request $request)
    {
        $this->validate($request, [
            'category_name' => 'required',
        ]);

        Category::create($request->all());

        return response()->json(['success' => true]);
    }

    // Edit method (for routes)
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    // Destroy method (for routes)
    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
