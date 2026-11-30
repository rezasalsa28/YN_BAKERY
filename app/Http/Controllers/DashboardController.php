<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CashierOrder;
use App\Models\CashierOrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    /**
     * Display role-based dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'owner') {
            $data = $this->getAdminDashboardData();
            return view('admins.dashboard', $data);
        }

        if ($user->role === 'cashier') {
            return view('cashiers.dashboard');
        }

        if ($user->role === 'customer') {
            return view('customers.dashboard');
        }

        abort(403, 'Unauthorized access.');
    }

    /**
     * Display detailed transaction reports for Admin/Owner.
     */
    public function reports(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'owner') {
            abort(403, 'Akses khusus Administrator Roemah Roti.');
        }

        // Quick Preset handling
        $preset = $request->query('preset');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        if ($preset === 'today') {
            $startDate = Carbon::today()->toDateString();
            $endDate = Carbon::today()->toDateString();
        } elseif ($preset === '7days') {
            $startDate = Carbon::today()->subDays(6)->toDateString();
            $endDate = Carbon::today()->toDateString();
        } elseif ($preset === 'month') {
            $startDate = Carbon::today()->startOfMonth()->toDateString();
            $endDate = Carbon::today()->toDateString();
        }

        $status = $request->query('status', 'Semua');
        $search = trim($request->query('search', ''));

        $allOrders = $this->getAllOrders();

        $filteredOrders = collect($allOrders)->filter(function ($order) use ($startDate, $endDate, $status, $search) {
            // Filter Status
            if ($status && $status !== 'Semua') {
                $orderStatus = strtolower($order['status'] ?? '');
                $targetStatus = strtolower($status);
                if ($orderStatus !== $targetStatus) {
                    return false;
                }
            }

            // Filter Date Range
            $orderDate = substr($order['datetime'], 0, 10);
            if ($startDate && $orderDate < $startDate) {
                return false;
            }
            if ($endDate && $orderDate > $endDate) {
                return false;
            }

            // Search query (Customer name or invoice code)
            if ($search !== '') {
                $query = strtolower($search);
                $matchInvoice = str_contains(strtolower($order['invoice_code']), $query);
                $matchCustomer = str_contains(strtolower($order['customer_name']), $query);
                if (!$matchInvoice && !$matchCustomer) {
                    return false;
                }
            }

            return true;
        })->values();

        // Summary Calculations
        $completedOrders = $filteredOrders->filter(function ($order) {
            $st = strtolower($order['status'] ?? '');
            return $st === 'selesai' || $st === 'completed' || $st === 'paid';
        });

        $totalRevenue = $completedOrders->sum('total_amount');
        $totalCount = $filteredOrders->count();
        $completedCount = $completedOrders->count();
        $averageOrderValue = $completedCount > 0 ? round($totalRevenue / $completedCount) : 0;
        
        $totalItemsSold = $completedOrders->sum(function ($order) {
            return collect($order['items'] ?? [])->sum('qty');
        });

        $summary = [
            'total_revenue' => $totalRevenue,
            'total_count' => $totalCount,
            'completed_count' => $completedCount,
            'average_order_value' => $averageOrderValue,
            'total_items_sold' => $totalItemsSold,
        ];

        // Prepare Report Sales Trend Chart Data (Grouped by date)
        $chartDates = [];
        $chartRevenues = [];
        $chartCounts = [];

        $groupedByDate = $filteredOrders->groupBy(function ($o) {
            return substr($o['datetime'], 0, 10);
        })->sortKeys();

        if ($groupedByDate->isNotEmpty()) {
            foreach ($groupedByDate as $dateKey => $ordersOnDate) {
                $chartDates[] = Carbon::parse($dateKey)->format('d M');
                $chartRevenues[] = (float) $ordersOnDate->where('status', 'Selesai')->sum('total_amount');
                $chartCounts[] = $ordersOnDate->count();
            }
        } else {
            for ($i = 6; $i >= 0; $i--) {
                $day = Carbon::today()->subDays($i);
                $chartDates[] = $day->format('d M');
                $chartRevenues[] = 0;
                $chartCounts[] = 0;
            }
        }

        $reportChartData = [
            'labels' => $chartDates,
            'revenue' => $chartRevenues,
            'orders_count' => $chartCounts,
        ];

        $filters = [
            'preset' => $preset,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'search' => $search,
        ];

        return view('admins.reports', [
            'orders' => $filteredOrders,
            'summary' => $summary,
            'filters' => $filters,
            'reportChartData' => $reportChartData,
        ]);
    }

    /**
     * Export reports as CSV.
     */
    public function exportReports(Request $request): StreamedResponse
    {
        $user = Auth::user();
        if ($user->role !== 'owner') {
            abort(403, 'Akses khusus Administrator Roemah Roti.');
        }

        $allOrders = $this->getAllOrders();

        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $status = $request->query('status', 'Semua');
        $search = trim($request->query('search', ''));

        $filteredOrders = collect($allOrders)->filter(function ($order) use ($startDate, $endDate, $status, $search) {
            if ($status && $status !== 'Semua' && strtolower($order['status']) !== strtolower($status)) {
                return false;
            }
            $orderDate = substr($order['datetime'], 0, 10);
            if ($startDate && $orderDate < $startDate) {
                return false;
            }
            if ($endDate && $orderDate > $endDate) {
                return false;
            }
            if ($search !== '') {
                $query = strtolower($search);
                $matchInvoice = str_contains(strtolower($order['invoice_code']), $query);
                $matchCustomer = str_contains(strtolower($order['customer_name']), $query);
                if (!$matchInvoice && !$matchCustomer) {
                    return false;
                }
            }
            return true;
        })->values();

        $fileName = 'Laporan_Penjualan_Roemah_Roti_' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($filteredOrders) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            fputcsv($handle, [
                'No',
                'Kode Invoice / Transaksi',
                'Tanggal & Waktu',
                'Nama Pelanggan',
                'Email',
                'No Telepon',
                'Rincian Item Produk',
                'Metode Pembayaran',
                'Total Pembayaran (Rp)',
                'Status'
            ]);

            foreach ($filteredOrders as $index => $order) {
                fputcsv($handle, [
                    $index + 1,
                    $order['invoice_code'],
                    $order['datetime'],
                    $order['customer_name'],
                    $order['customer_email'],
                    $order['customer_phone'],
                    $order['items_summary'],
                    $order['payment_method'],
                    $order['total_amount'],
                    $order['status'],
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Gather Admin Dashboard metrics, charts, top products, low-stock alerts, & recent orders (From real DB).
     */
    private function getAdminDashboardData(): array
    {
        $allOrders = collect($this->getAllOrders());

        $totalRevenue = (float) CashierOrder::sum('total_amount');
        $totalOrders = CashierOrder::count();
        $totalItemsSold = (int) CashierOrderItem::sum('quantity');

        // Transactions today
        $today = Carbon::today();
        $todayTransactions = CashierOrder::whereDate('created_at', $today)->count();
        $todayRevenue = (float) CashierOrder::whereDate('created_at', $today)->sum('total_amount');

        $kpi = [
            'total_revenue' => $totalRevenue,
            'total_revenue_formatted' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
            'total_orders' => $totalOrders,
            'total_items_sold' => $totalItemsSold,
            'today_transactions' => $todayTransactions,
            'today_revenue' => $todayRevenue,
        ];

        // 7-Day Sales Trend (Dynamic from real database)
        $chartLabels = [];
        $chartRevenue = [];
        $chartOrdersCount = [];

        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayOrders = CashierOrder::whereDate('created_at', $day)->get();
            $chartLabels[] = $day->format('d M');
            $chartRevenue[] = (float) $dayOrders->sum('total_amount');
            $chartOrdersCount[] = $dayOrders->count();
        }

        $chartData = [
            'labels' => $chartLabels,
            'revenue' => $chartRevenue,
            'orders_count' => $chartOrdersCount,
        ];

        // 5 Recent Orders
        $recentOrders = $allOrders->take(5)->values();

        // 1. TOP PRODUK TERLARIS (From real DB)
        $topSellingProducts = $this->getTopSellingProducts();

        // 2. RINGKASAN PRODUK STOK MENIPIS / PERLU PERHATIAN
        $lowStockProducts = $this->getLowStockProducts();

        // 3. STATISTIK INVENTARIS TOKO
        $inventoryStats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('is_available', true)->where('stock', '>', 0)->count(),
            'total_categories' => Category::count(),
            'low_stock_count' => Product::where('stock', '<=', 10)->where('stock', '>', 0)->count(),
        ];

        return [
            'kpi' => $kpi,
            'chartData' => $chartData,
            'recentOrders' => $recentOrders,
            'topSellingProducts' => $topSellingProducts,
            'lowStockProducts' => $lowStockProducts,
            'inventoryStats' => $inventoryStats,
        ];
    }

    /**
     * Get Top-Selling Products directly from database sales.
     */
    private function getTopSellingProducts(): array
    {
        $realTop = CashierOrderItem::select('product_name', 'product_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('product_name', 'product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        if ($realTop->isNotEmpty()) {
            return $realTop->map(function ($item, $index) {
                $product = Product::with('category')->find($item->product_id);
                return [
                    'rank' => $index + 1,
                    'name' => $item->product_name,
                    'category' => $product && $product->category ? $product->category->name : 'Roti & Kue',
                    'price' => $product ? (float)$product->price : (float)($item->total_revenue / max(1, $item->total_qty)),
                    'total_qty' => (int) $item->total_qty,
                    'total_revenue' => (float) $item->total_revenue,
                    'image' => $product ? $product->image_url : null,
                    'product_id' => $item->product_id,
                ];
            })->toArray();
        }

        // If no sales yet, show top 5 available products with 0 sold
        return Product::with('category')
            ->where('is_available', true)
            ->take(5)
            ->get()
            ->map(function ($product, $index) {
                return [
                    'rank' => $index + 1,
                    'name' => $product->name,
                    'category' => $product->category ? $product->category->name : 'Roti & Kue',
                    'price' => (float) $product->price,
                    'total_qty' => 0,
                    'total_revenue' => 0,
                    'image' => $product->image_url,
                    'product_id' => $product->id,
                ];
            })->toArray();
    }

    /**
     * Get Products with Low Stock (stock <= 10) directly from database.
     */
    private function getLowStockProducts(): array
    {
        $products = Product::with('category')
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        if ($products->isNotEmpty()) {
            return $products->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'category' => $p->category ? $p->category->name : 'Menu Bakery',
                    'price' => $p->price,
                    'stock' => $p->stock,
                    'is_available' => $p->is_available,
                    'image' => $p->image_url,
                ];
            })->toArray();
        }

        // Fallback: pick products with lowest stock in database
        return Product::with('category')
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'category' => $p->category ? $p->category->name : 'Menu Bakery',
                    'price' => $p->price,
                    'stock' => $p->stock,
                    'is_available' => $p->is_available,
                    'image' => $p->image_url,
                ];
            })->toArray();
    }

    /**
     * Return all real orders directly from CashierOrder table in database.
     */
    private function getAllOrders(): array
    {
        $orders = CashierOrder::with(['items', 'cashier'])
            ->orderBy('created_at', 'desc')
            ->get();

        $realOrders = [];

        foreach ($orders as $o) {
            $itemsList = [];
            $itemsSummaryParts = [];

            foreach ($o->items as $item) {
                $itemsList[] = [
                    'name' => $item->product_name,
                    'qty' => (int) $item->quantity,
                    'price' => (float) $item->product_price,
                    'subtotal' => (float) $item->subtotal,
                ];
                $itemsSummaryParts[] = $item->product_name . ' (' . $item->quantity . ')';
            }

            $realOrders[] = [
                'id' => $o->id,
                'invoice_code' => $o->invoice_number,
                'datetime' => $o->created_at->format('Y-m-d H:i'),
                'customer_name' => $o->customer_name ?: 'Walk-in Customer',
                'customer_email' => optional($o->cashier)->email ?? 'kasir@roemahroti.com',
                'customer_phone' => '-',
                'payment_method' => strtoupper($o->payment_method),
                'status' => 'Selesai',
                'notes' => $o->notes ?: 'Transaksi Kasir POS',
                'items' => $itemsList,
                'items_summary' => implode(', ', $itemsSummaryParts) ?: 'Item Bakery',
                'total_amount' => (float) $o->total_amount,
            ];
        }

        return $realOrders;
    }
}
