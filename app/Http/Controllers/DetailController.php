<?php

namespace App\Http\Controllers;

use App\Models\Category;

class DetailController extends Controller
{
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $articles = $category->articles;
        return view('detail', compact('category', 'articles'));
    }
}
