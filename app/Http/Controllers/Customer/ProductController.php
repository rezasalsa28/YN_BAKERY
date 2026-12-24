<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Katalog produk (semua / per kategori).
     */
    public function index(Request $request)
    {
        $categories = Category::all();
        $query      = Product::where('is_available', true)
            ->where('is_active', true)
            ->with('category');

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12)->withQueryString();

        return view('customers.products.index', compact('products', 'categories'));
    }

    /**
     * Detail produk.
     */
    public function show(Product $product)
    {
        $product->load('category');

        // Related products dari kategori yang sama
        $related = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->where('is_active', true)
            ->take(4)
            ->get();

        // Cek apakah produk ini difavoritkan user yang login
        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = auth()->user()->favorites()
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('customers.products.show', compact('product', 'related', 'isFavorited'));
    }
}
