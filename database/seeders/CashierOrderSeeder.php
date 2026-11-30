<?php

namespace Database\Seeders;

use App\Models\CashierOrder;
use App\Models\CashierOrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CashierOrderSeeder extends Seeder
{
    public function run(): void
    {
        $cashier = User::where('role', 'cashier')->first() ?? User::where('role', 'owner')->first() ?? User::first();

        if (!$cashier) {
            return;
        }

        $products = Product::where('is_available', true)->get();
        if ($products->isEmpty()) {
            return;
        }

        // Only seed if empty
        if (CashierOrder::count() > 0) {
            return;
        }

        $sampleCustomers = [
            ['name' => 'Siti Rahma', 'method' => 'cash'],
            ['name' => 'Budi Santoso', 'method' => 'transfer'],
            ['name' => 'Dewi Lestari', 'method' => 'cash'],
            ['name' => 'Ahmad Fauzi', 'method' => 'transfer'],
            ['name' => 'Rina Wijaya', 'method' => 'cash'],
            ['name' => 'Hendra Setiawan', 'method' => 'cash'],
            ['name' => 'Maya Putri', 'method' => 'transfer'],
            ['name' => 'Dian Kusuma', 'method' => 'cash'],
            ['name' => 'Fajar Nugraha', 'method' => 'cash'],
            ['name' => 'Eka Prasetya', 'method' => 'transfer'],
        ];

        $orderIndex = 1;

        // Distribute over the past 5 days and today
        for ($daysAgo = 5; $daysAgo >= 0; $daysAgo--) {
            $date = Carbon::today()->subDays($daysAgo)->setTime(rand(9, 19), rand(10, 50));
            $ordersCount = ($daysAgo === 0) ? 3 : rand(1, 2);

            for ($k = 0; $k < $ordersCount; $k++) {
                $cust = $sampleCustomers[($orderIndex - 1) % count($sampleCustomers)];
                $orderProducts = $products->random(rand(2, 4));

                $totalAmount = 0;
                $itemsData = [];

                foreach ($orderProducts as $prod) {
                    $qty = rand(1, 3);
                    $price = (float) $prod->price;
                    $subtotal = $qty * $price;
                    $totalAmount += $subtotal;

                    $itemsData[] = [
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'product_price' => $price,
                        'quantity' => $qty,
                        'subtotal' => $subtotal,
                    ];
                }

                $amountPaid = ($cust['method'] === 'cash')
                    ? (ceil($totalAmount / 10000) * 10000)
                    : $totalAmount;
                $changeAmount = $amountPaid - $totalAmount;

                $orderDate = $date->copy()->addMinutes($k * 45);

                $order = CashierOrder::create([
                    'invoice_number' => 'INV-' . $orderDate->format('Ymd') . '-' . str_pad($orderIndex, 4, '0', STR_PAD_LEFT),
                    'cashier_id' => $cashier->id,
                    'customer_name' => $cust['name'],
                    'total_amount' => $totalAmount,
                    'amount_paid' => $amountPaid,
                    'change_amount' => $changeAmount,
                    'payment_method' => $cust['method'],
                    'notes' => 'Pesanan Kasir Roemah Roti',
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);

                foreach ($itemsData as $item) {
                    CashierOrderItem::create([
                        'cashier_order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'product_name' => $item['product_name'],
                        'product_price' => $item['product_price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => $orderDate,
                        'updated_at' => $orderDate,
                    ]);
                }

                $orderIndex++;
            }
        }
    }
}
