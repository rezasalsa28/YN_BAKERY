<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $promos     = Promo::active()->latest()->take(5)->get();
        $categories = Category::withCount('products')->get();
        $featured   = Product::where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('customers.dashboard', compact('promos', 'categories', 'featured'));
    }
}
