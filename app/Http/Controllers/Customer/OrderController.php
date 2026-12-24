<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Riwayat semua pesanan customer.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $allowedStatuses = ['pending', 'paid', 'processing', 'ready', 'completed', 'cancelled'];

        $query = Order::with('items')
            ->where('user_id', Auth::id());

        if ($status && in_array($status, $allowedStatuses, true)) {
            $query->where('status', $status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customers.orders.index', compact('orders', 'status'));
    }

    /**
     * Detail satu pesanan.
     */
    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $order->load('items.product');

        return view('customers.orders.show', compact('order'));
    }
}
