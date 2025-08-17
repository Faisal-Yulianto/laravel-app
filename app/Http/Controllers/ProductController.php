<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $cacheKey = 'products_' . md5(json_encode($request->query()));

        $products = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($request) {
            return Product::select('id', 'name', 'price', 'image_url', 'category_id')
                ->when($request->filled('category_id'), fn($q) => $q->category($request->category_id))
                ->when($request->filled('search'), fn($q) => $q->search($request->search))
                ->when($request->filled('min_price'), fn($q) => $q->minPrice($request->min_price))
                ->when($request->filled('max_price'), fn($q) => $q->maxPrice($request->max_price))
                ->sortBy($request->sort)
                ->paginate(10);
        });

        $products->appends($request->query());

        $categories = Cache::remember('categories_with_products', now()->addMinutes(10), function () {
            return Category::whereHas('products')
                ->select('id', 'name')
                ->get();
        });

        return view('products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'variants', 'reviews.user'])->findOrFail($id);

        return view('products.detail', compact('product'));
    }
}
