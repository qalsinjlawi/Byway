<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('courses')->latest()->paginate(12);
        
        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $category->load(['courses' => function($query) {
            $query->where('status', 'published')->with('mentor.user');
        }]);
        
        return view('categories.show', compact('category'));
    }
}