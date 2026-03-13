<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('category')->latest()->paginate(15);
        return view('admin.items.index', compact('items'));
    }

    public function create()
    {
        $categories = MenuCategory::all();
        return view('admin.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_category_id' => 'required|exists:menu_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_recommended' => 'boolean',
            'is_active' => 'boolean',
        ]);

        MenuItem::create($validated);

        return redirect()->route('admin.items.index')->with('success', 'Menu item created successfully.');
    }

    public function edit(MenuItem $item)
    {
        $categories = MenuCategory::all();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, MenuItem $item)
    {
        $validated = $request->validate([
            'menu_category_id' => 'required|exists:menu_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'is_recommended' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $item->update($validated);

        return redirect()->route('admin.items.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(MenuItem $item)
    {
        $item->delete();
        return redirect()->route('admin.items.index')->with('success', 'Menu item deleted successfully.');
    }
}
