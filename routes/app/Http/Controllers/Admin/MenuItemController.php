<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuItemController extends Controller
{
    /** List every menu item. */
    public function index()
    {
        $menuItems = MenuItem::with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        return view('admin.menu-items.index', compact('menuItems'));
    }

    /** Show the create form. */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $menuItem = new MenuItem(['is_available' => true]);

        return view('admin.menu-items.create', compact('categories', 'menuItem'));
    }

    /** Validate and save a new menu item. */
    public function store(Request $request)
    {
        $data = $this->validated($request);

        MenuItem::create($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item "' . $data['name'] . '" was added.');
    }

    /** Show the edit form. */
    public function edit(MenuItem $menuItem)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.menu-items.edit', compact('categories', 'menuItem'));
    }

    /** Validate and update a menu item. */
    public function update(Request $request, MenuItem $menuItem)
    {
        $data = $this->validated($request, $menuItem);

        $menuItem->update($data);

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item "' . $menuItem->name . '" was updated.');
    }

    /** Delete a menu item (blocked if it was already ordered). */
    public function destroy(MenuItem $menuItem)
    {
        if ($menuItem->orderItems()->exists()) {
            return redirect()->route('admin.menu-items.index')
                ->with('error', '"' . $menuItem->name . '" is part of existing orders and cannot be deleted. Mark it as not available instead.');
        }

        $name = $menuItem->name;
        $menuItem->delete();

        return redirect()->route('admin.menu-items.index')
            ->with('success', 'Menu item "' . $name . '" was deleted.');
    }

    private function validated(Request $request, ?MenuItem $menuItem = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('menu_items', 'name')
                    ->where(fn ($query) => $query->where('category_id', $request->input('category_id')))
                    ->ignore($menuItem?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'category_id.required' => 'Please choose a category.',
            'name.unique' => 'That category already has an item with this name.',
        ]);

        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
