<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function show(Category $category)
    {
        $movies = $category->movies()->with('categories')
            ->withAvg('ratings', 'rating')->orderByDesc('release_date')->paginate(12);

        return view('categories.show', compact('category', 'movies'));
    }
}
