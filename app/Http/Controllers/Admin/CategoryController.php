<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    /**
     * Display categories
     */
    public function index()
    {
        $categories = Category::orderBy('id', 'DESC')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store category
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $category = new Category();

        $category->name = $request->name;

        if ($request->hasFile('image')) {

            $fileName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/categories'),
                $fileName
            );

            $category->image = '/images/categories/' . $fileName;
        }

        $category->save();

        return redirect()
            ->route('backend.categories.index')
            ->with('success', 'Category created successfully!');
    }

    /**
     * Display category
     */
    public function show(string $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update category
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
        ]);

        $category = Category::findOrFail($id);

        $category->name = $request->name;

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                !empty($category->image) &&
                File::exists(public_path($category->image))
            ) {
                File::delete(public_path($category->image));
            }

            // Upload new image
            $fileName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images/categories'),
                $fileName
            );

            $category->image = '/images/categories/' . $fileName;
        }

        $category->save();

        return redirect()
            ->route('backend.categories.index')
            ->with('success', 'Category updated successfully!');
    }

    /**
     * Delete category
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        try {

            // Delete category from database
            $category->delete();

            // Delete category image after successful database deletion
            if (
                !empty($category->image) &&
                File::exists(public_path($category->image))
            ) {
                File::delete(public_path($category->image));
            }

            return redirect()
                ->route('backend.categories.index')
                ->with('success', 'Category deleted successfully!');

        } catch (QueryException $e) {

            return redirect()
                ->route('backend.categories.index')
                ->with('error', 'Cannot delete category because products are connected to it.');

        }
    }
}