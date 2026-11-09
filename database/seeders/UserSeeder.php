<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // CUSTOMER
        $customer = User::firstOrNew([
            'email' => 'customer@bakery.com',
        ]);

        $customer->name = 'Bakery Customer';
        $customer->password = Hash::make('12345678');
        $customer->role = 'customer';
        $customer->save();

        // ADMIN
        $owner = User::firstOrNew([
            'email' => 'admin@bakery.com',
        ]);

        $owner->name = 'Bakery Admin';
        $owner->password = Hash::make('12345678');
        $owner->role = 'owner';
        $owner->save();

        // CASHIER
        $cashier = User::firstOrNew([
            'email' => 'cashier@bakery.com',
        ]);

        $cashier->name = 'Bakery Cashier';
        $cashier->password = Hash::make('12345678');
        $cashier->role = 'cashier';
        $cashier->save();
    }
}
