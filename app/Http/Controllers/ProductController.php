<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;

class ProductController extends Controller
{
    public function index()
    {
        // Ambil produk yang tersedia beserta kategorinya
        $productData = Product::with('category')
            ->where('is_available', true)
            ->get();

        $promos = Promo::active()->latest()->get();

        // Ambil kategori secara otomatis dari produk yang tersedia
        $categories = $productData
            ->pluck('category.name')
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Sesuaikan data database dengan struktur yang digunakan tampilan
        $products = $productData->map(function ($product) {
            return [
                'id' => $product->id,
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name ?? 'Uncategorized',
                'description' => $product->description ?? '',
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'label' => null,
                'image' => $product->image_url,
            ];
        })->values();

        return view('product', compact('products', 'categories','promos'));
    }
}
