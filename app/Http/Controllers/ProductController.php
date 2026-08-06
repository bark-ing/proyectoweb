<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->float('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->float('max_price'));
        }

        $products = $query->orderBy('name')->paginate(9)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->load('category');

        $id = (int) $id;

        $idsVistos = json_decode($request->cookie('ultimos_productos_vistos', '[]'), true) ?? [];
        $idsVistos = array_map('intval', $idsVistos);
        $idsVistos = array_values(array_diff($idsVistos, [$id]));
        array_unshift($idsVistos, $id);
        $idsVistos = array_slice($idsVistos, 0, 5);

        $cookie = cookie('ultimos_productos_vistos', json_encode($idsVistos), 45000);

        $recomendados = Product::where('is_active', true)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return response()
            ->view('products.show', compact('product', 'recomendados'))
            ->cookie($cookie);
    }
}
