<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Daftar menu favorit customer.
     */
    public function index()
    {
        $favorites = Favorite::with('product.category')
            ->where('user_id', Auth::id())
            ->whereHas('product')
            ->latest()
            ->paginate(12);

        return view('customers.favorites.index', compact('favorites'));
    }

    /**
     * Toggle favorit (tambah / hapus).
     */
    public function toggle(Request $request, Product $product)
    {
        $existing = Favorite::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existing) {
            $existing->delete();

            if ($request->expectsJson()) {
                return response()->json([
                    'favorited' => false,
                    'message' => 'Dihapus dari menu favorit.',
                ]);
            }

            return back()->with('success', 'Dihapus dari menu favorit.');
        }

        Favorite::create([
            'user_id'    => Auth::id(),
            'product_id' => $product->id,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => true,
                'message' => 'Ditambahkan ke menu favorit!',
            ]);
        }

        return back()->with('success', 'Ditambahkan ke menu favorit!');
    }
}
