<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CashierOrder;
use App\Models\CashierOrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashierMenuController extends Controller
{
    /**
     * Cashier Menu Page — browse products & add to cart (session-based).
     */
    public function menu(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $selectedCategory = $request->query('category');
        $search = $request->query('search');

        $query = Product::where('is_available', true)
            ->where('stock', '>', 0);

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $products = $query->orderBy('name')->get();

        // Cart count from session
        $cart = session()->get('cashier_cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('cashiers.menu', compact('categories', 'products', 'selectedCategory', 'search', 'cart', 'cartCount'));
    }

    /**
     * Add a product to the session cart.
     */
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $cart = session()->get('cashier_cart', []);

        $productId = (string) $product->id;

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'quantity' => $request->quantity,
                'image' => $product->image,
            ];
        }

        // Validate stock limit
        if ($cart[$productId]['quantity'] > $product->stock) {
            $cart[$productId]['quantity'] = $product->stock;
        }

        session()->put('cashier_cart', $cart);

        return redirect()->route('cashier.menu')
            ->with('success', $product->name . ' berhasil ditambahkan ke keranjang.');
    }

    /**
     * Cart Page — view & manage cart items.
     */
    public function cart()
    {
        $cart = session()->get('cashier_cart', []);

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        return view('cashiers.cart', compact('cart', 'totalAmount'));
    }

    /**
     * Update quantity in cart.
     */
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cashier_cart', []);
        $productId = (string) $request->product_id;

        if ($request->quantity <= 0) {
            unset($cart[$productId]);
        } else {
            if (isset($cart[$productId])) {
                // Validate stock
                $product = Product::find($request->product_id);
                $maxQty = $product ? $product->stock : $request->quantity;
                $cart[$productId]['quantity'] = min($request->quantity, $maxQty);
            }
        }

        session()->put('cashier_cart', $cart);

        return redirect()->route('cashier.cart')
            ->with('success', 'Keranjang berhasil diperbarui.');
    }

    /**
     * Remove a single item from cart.
     */
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cashier_cart', []);
        $productId = (string) $request->product_id;

        unset($cart[$productId]);
        session()->put('cashier_cart', $cart);

        return redirect()->route('cashier.cart')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    /**
     * Clear entire cart.
     */
    public function clearCart()
    {
        session()->forget('cashier_cart');

        return redirect()->route('cashier.cart')
            ->with('success', 'Keranjang berhasil dikosongkan.');
    }

    /**
     * Checkout — process cart into a cashier order.
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
            'payment_method' => 'required|in:cash,qris',
            'amount_paid' => 'required_if:payment_method,cash|nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran harus Tunai (Cash) atau QRIS.',
            'amount_paid.required_if' => 'Nominal bayar wajib diisi untuk pembayaran tunai.',
            'amount_paid.numeric' => 'Nominal bayar harus berupa angka.',
            'amount_paid.min' => 'Nominal bayar tidak boleh kurang dari 0.',
        ]);

        $cart = session()->get('cashier_cart', []);

        if (empty($cart)) {
            return redirect()->route('cashier.cart')
                ->with('error', 'Keranjang kosong! Tambahkan produk terlebih dahulu.');
        }

        // Calculate total
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        $isQris = $request->payment_method === 'qris';

        if ($isQris) {
            $amountPaid = $totalAmount;
            $changeAmount = 0;
        } else {
            $amountPaid = (float) ($request->amount_paid ?? 0);

            // Validate amount paid for cash transactions
            if ($request->amount_paid === null || $request->amount_paid === '' || $amountPaid < $totalAmount) {
                return redirect()->route('cashier.cart')
                    ->withInput()
                    ->with('error', 'Jumlah bayar tidak mencukupi! Total: Rp ' . number_format($totalAmount, 0, ',', '.'));
            }

            $changeAmount = $amountPaid - $totalAmount;
        }

        DB::beginTransaction();

        try {
            // Create order
            $order = CashierOrder::create([
                'invoice_number' => CashierOrder::generateInvoiceNumber(),
                'cashier_id' => Auth::id(),
                'customer_name' => $request->customer_name ?: 'Walk-in Customer',
                'total_amount' => $totalAmount,
                'amount_paid' => $amountPaid,
                'change_amount' => $changeAmount,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // Create order items & reduce stock
            foreach ($cart as $item) {
                CashierOrderItem::create([
                    'cashier_order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Reduce stock
                $product = Product::find($item['product_id']);
                if ($product) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            DB::commit();

            // Clear cart
            session()->forget('cashier_cart');

            $successMessage = $isQris
                ? 'Transaksi QRIS berhasil! Invoice: ' . $order->invoice_number . ' | Total: Rp ' . number_format($totalAmount, 0, ',', '.')
                : 'Transaksi berhasil! Invoice: ' . $order->invoice_number . ' | Kembalian: Rp ' . number_format($changeAmount, 0, ',', '.');

            return redirect()->route('cashier.purchase-history')
                ->with('print_order_id', $order->id)
                ->with('success', $successMessage);

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('cashier.cart')
                ->with('error', 'Terjadi kesalahan saat memproses transaksi. Silakan coba lagi.');
        }
    }

    /**
     * Purchase History Page — list all cashier orders.
     */
    public function purchaseHistory(Request $request)
    {
        $search = $request->query('search');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = CashierOrder::where('cashier_id', Auth::id())
            ->with('items');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%');
            });
        }

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $orders = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Summary stats
        $todayOrders = CashierOrder::where('cashier_id', Auth::id())
            ->whereDate('created_at', today())
            ->count();

        $todayRevenue = CashierOrder::where('cashier_id', Auth::id())
            ->whereDate('created_at', today())
            ->sum('total_amount');

        $totalAllOrders = CashierOrder::where('cashier_id', Auth::id())
            ->count();

        return view('cashiers.purchase-history', compact(
            'orders', 'search', 'dateFrom', 'dateTo',
            'todayOrders', 'todayRevenue', 'totalAllOrders'
        ));
    }

    /**
     * Show detail of a single order.
     */
    public function orderDetail($id)
    {
        $order = CashierOrder::where('cashier_id', Auth::id())
            ->with(['items', 'cashier'])
            ->findOrFail($id);

        return response()->json($order);
    }
}
