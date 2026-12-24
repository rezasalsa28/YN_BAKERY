<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang.
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get()
            ->filter(fn ($item) => $item->product !== null)
            ->values();

        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->qty);

        return view('customers.cart.index', compact('cartItems', 'total'));
    }

    /**
     * Tambah produk ke keranjang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty     = (int) ($request->qty ?? 1);

        if (!$product->is_available || !$product->is_active) {
            return back()->with('error', 'Produk sedang tidak tersedia.');
        }

        // Cek stok
        if ($product->stock < $qty) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            $newQty = $cart->qty + $qty;
            if ($product->stock < $newQty) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah tersebut.');
            }
            $cart->update(['qty' => $newQty]);
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'qty'        => $qty,
            ]);
        }

        return redirect()->route('customer.cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update qty item keranjang.
     */
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        if ($cart->product->stock < $request->qty) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart->update(['qty' => $request->qty]);

        return back()->with('success', 'Jumlah berhasil diperbarui.');
    }

    /**
     * Hapus item dari keranjang.
     */
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
