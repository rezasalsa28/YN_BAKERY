<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $promoOnly = $request->boolean('promo');
        $activePromos = Promo::active()->get();

        // Daftar produk promo yang disinkronkan dengan database
        $promoProductNames = [
            'Butter Cheese Bread',
            'Cheese Bolognese Bread',
            'Chocolate Bread',
            'Chocolate-Drizzled Pastry',
            'Caramel Iced Coffee',
            'Iced Matcha Latte',
        ];

        // Ambil produk yang tersedia beserta kategorinya
        $productData = Product::with('category')
            ->where('is_available', true)
            ->get();

        // Ambil kategori secara otomatis dari produk yang tersedia
        $categories = $productData
            ->pluck('category.name')
            ->filter()
            ->unique()
            ->values()
            ->all();

        // Ambil daftar ID produk favorit milik customer yang login
        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()->pluck('product_id')->all()
            : [];

        // Sesuaikan data database dengan struktur yang digunakan tampilan
        $products = $productData->map(function ($product) use ($promoProductNames, $favoriteIds) {
            $isPromo = in_array($product->name, $promoProductNames, true);

            return [
                'id' => $product->id,
                'slug' => $product->slug,
                'name' => $product->name,
                'category' => $product->category?->name ?? 'Uncategorized',
                'description' => $product->description ?? '',
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'is_promo' => $isPromo,
                'is_favorited' => in_array($product->id, $favoriteIds, true),
                'label' => $isPromo ? 'PROMO SPESIAL' : null,
                'image' => $product->image_url,
            ];
        })->values();

        return view('product', compact('products', 'categories', 'promoOnly', 'activePromos'));
    }
}
