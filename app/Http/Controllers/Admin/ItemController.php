<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Http\Requests\ItemsRequest;
use Illuminate\Support\Facades\File;

class ItemController extends Controller
{
    // Show all items
    public function index()
    {
        $items = Item::orderBy('id', 'DESC')->get();

        return view('admin.items.index', compact('items'));
    }

    // Show create form
    public function create()
    {
        $categories = Category::all();

        return view('admin.items.create', compact('categories'));
    }

    // Store new item
    public function store(ItemsRequest $request)
    {
        $item = new Item();

        $item->code_no = $request->code_no;
        $item->name = $request->name;
        $item->price = $request->price;
        $item->discount = $request->discount;
        $item->in_stock = $request->in_stock;
        $item->description = $request->description;
        $item->category_id = $request->category_id;

        // Upload 4 images
        $imageFields = ['image', 'image_2', 'image_3', 'image_4'];

        foreach ($imageFields as $field) {

            if ($request->hasFile($field)) {

                $file = $request->file($field);

                $fileName = time() . '_' . $field . '_' .
                            uniqid() . '.' . $file->extension();

                $file->move(
                    public_path('images/items'),
                    $fileName
                );

                $item->$field = '/images/items/' . $fileName;
            }
        }

        $item->save();

        return redirect()
            ->route('backend.items.index')
            ->with('success', 'Item created successfully!');
    }

    // Show item
    public function show(string $id)
    {
        $item = Item::findOrFail($id);

        return view('admin.items.show', compact('item'));
    }

    // Show edit form
    public function edit(string $id)
    {
        $item = Item::findOrFail($id);

        $categories = Category::all();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    // Update item
    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);

        $request->validate([

            'code_no' => 'required',
            'name' => 'required',

            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image_4' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',

            'price' => 'required|numeric',
            'discount' => 'required|numeric',
            'in_stock' => 'required|in:0,1',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',

        ]);

        // Update normal fields
        $item->code_no = $request->code_no;
        $item->name = $request->name;
        $item->price = $request->price;
        $item->discount = $request->discount;
        $item->in_stock = $request->in_stock;
        $item->description = $request->description;
        $item->category_id = $request->category_id;

        // Update images separately
        $imageFields = ['image', 'image_2', 'image_3', 'image_4'];

        foreach ($imageFields as $field) {

            if ($request->hasFile($field)) {

                // Delete old image if it exists
                if (
                    !empty($item->$field) &&
                    File::exists(public_path($item->$field))
                ) {
                    File::delete(public_path($item->$field));
                }

                // Upload new image
                $file = $request->file($field);

                $fileName = time() . '_' . $field . '_' .
                            uniqid() . '.' . $file->extension();

                $file->move(
                    public_path('images/items'),
                    $fileName
                );

                $item->$field = '/images/items/' . $fileName;
            }
        }

        $item->save();

        return redirect()
            ->route('backend.items.index')
            ->with('success', 'Item updated successfully!');
    }

    // Delete item
    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);

        // Delete all 4 images
        $imageFields = ['image', 'image_2', 'image_3', 'image_4'];

        foreach ($imageFields as $field) {

            if (
                !empty($item->$field) &&
                File::exists(public_path($item->$field))
            ) {
                File::delete(public_path($item->$field));
            }
        }

        $item->delete();

        return redirect()
            ->route('backend.items.index')
            ->with('success', 'Item deleted successfully!');
    }
}