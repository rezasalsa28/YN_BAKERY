<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Bread',
            'Pastry',
            'Cakes',
            'Cookies',
            'Drinks',
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name' => $category],
                [
                    'slug' => Str::slug($category),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
