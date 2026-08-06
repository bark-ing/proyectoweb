<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->get();
        $featured = Product::where('is_active', true)->with('category')->orderByDesc('created_at')->take(8)->get();

        return view('home', compact('categories', 'featured'));
    }
}
