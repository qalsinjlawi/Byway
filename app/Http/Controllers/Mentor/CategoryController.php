<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('courses')->latest()->paginate(12);
        
        return view('mentor.categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $category->load(['courses' => function($query) {
            $query->with('mentor.user');
        }]);
        
        return view('mentor.categories.show', compact('category'));
    }

    public function create()
    {
        return view('mentor.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $category = Category::create($validated);

        return redirect()->route('mentor.categories.show', $category)->with('success', 'Category created successfully');
    }

    public function edit(Category $category)
    {
        return view('mentor.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['name']);

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::delete($category->image);
            }
            $validated['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($validated);

        return redirect()->route('mentor.categories.show', $category)->with('success', 'Category updated successfully');
    }

    public function destroy(Category $category)
    {
        if ($category->courses()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category with courses');
        }

        if ($category->image) {
            Storage::delete($category->image);
        }
        
        $category->delete();
        
        return redirect()->route('mentor.categories.index')->with('success', 'Category deleted successfully');
    }
}