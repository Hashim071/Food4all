<?php

// app/Http/Controllers/Ngo/AllCategories/CategoryController.php

namespace App\Http\Controllers\Ngo\AllCategories;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderByDesc('created_at')->paginate(10);
        return view('ngo.all_categories.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        // Handle image upload (optional)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('categories', 'public'); // stores to storage/app/public/categories
        }

        // Checkbox-safe cast
        $data['is_active'] = $request->boolean('is_active');

        Category::create($data);

        return redirect()->route('all_categories.index')
            ->with('success', 'Category added successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        // New image? delete old + save new
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('categories', 'public');
        }

        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()->route('all_categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }
        $category->delete();

        return redirect()->route('all_categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
