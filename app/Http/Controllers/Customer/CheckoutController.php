<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /**
     * Halaman payment/checkout – ringkasan pesanan.
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->qty);

        return view('customers.checkout.index', compact('cartItems', 'total'));
    }

    /**
     * Proses pemesanan (buat order dari cart).
     */
    public function store(Request $request)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang Anda masih kosong.');
        }

        // Validasi stok
        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->qty) {
                return back()->with('error', "Stok '{$item->product->name}' tidak mencukupi.");
            }
        }

        $total = $cartItems->sum(fn ($item) => $item->product->price * $item->qty);

        DB::transaction(function () use ($cartItems, $total, $request) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id'      => Auth::id(),
                'total'        => $total,
                'status'       => 'pending',
                'notes'        => $request->notes,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item->product_id,
                    'product_name' => $item->product->name,
                    'price'        => $item->product->price,
                    'qty'          => $item->qty,
                    'subtotal'     => $item->product->price * $item->qty,
                ]);

                // Kurangi stok
                $item->product->decrement('stock', $item->qty);
            }

            // Kosongkan cart
            Cart::where('user_id', Auth::id())->delete();

            // Redirect ke halaman upload bukti pembayaran
            session()->flash('order_id', $order->id);
        });

        return redirect()->route('customer.checkout.payment', session('order_id'))
            ->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
    }

    /**
     * Halaman upload bukti pembayaran.
     */
    public function payment(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items');

        return view('customers.checkout.payment', compact('order'));
    }

    /**
     * Upload bukti pembayaran.
     */
    public function uploadProof(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('payment_proof')
            ->store('payment-proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'status'        => 'paid',
            'paid_at'       => now(),
        ]);

        return redirect()->route('customer.orders.index')
            ->with('success', 'Bukti pembayaran berhasil diupload! Pesanan Anda sedang diverifikasi.');
    }
}
