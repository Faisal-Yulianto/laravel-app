<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::select('id', 'name', 'price', 'image_url', 'category_id');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('sort')) {
            $query->when($request->sort === 'name_asc', fn($q) => $q->orderBy('name', 'asc'))
                ->when($request->sort === 'name_desc', fn($q) => $q->orderBy('name', 'desc'));
        } else {
            $query->orderBy('id', 'asc');
        }

        $products = $query->paginate(10)->appends($request->query());

        $categories = Category::whereHas('products')->select('id', 'name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'variants', 'reviews.user'])->findOrFail($id);

        return view('products.detail', compact('product'));
    }
}
