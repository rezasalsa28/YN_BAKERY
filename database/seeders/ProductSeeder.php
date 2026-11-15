<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            ['name' => 'Roti & Toast', 'slug' => 'roti-toast'],
            ['name' => 'Kue & Pastry', 'slug' => 'kue-pastry'],
            ['name' => 'Cookies & Camilan', 'slug' => 'cookies-camilan'],
            ['name' => 'Minuman', 'slug' => 'minuman'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Products
        $products = [
            // Roti & Toast
            ['category' => 'roti-toast', 'name' => 'Roti Tawar Gandum', 'description' => 'Roti tawar gandum segar, cocok untuk sarapan.', 'price' => 18000, 'stock' => 50],
            ['category' => 'roti-toast', 'name' => 'Roti Sobek Cokelat', 'description' => 'Roti sobek lembut dengan isian cokelat.', 'price' => 25000, 'stock' => 40],
            ['category' => 'roti-toast', 'name' => 'Roti Mentega', 'description' => 'Roti panggang mentega klasik.', 'price' => 15000, 'stock' => 60],
            ['category' => 'roti-toast', 'name' => 'Roti Sosis Keju', 'description' => 'Roti gurih dengan sosis dan keju mozarella.', 'price' => 22000, 'stock' => 35],
            ['category' => 'roti-toast', 'name' => 'French Toast', 'description' => 'Toast ala Prancis dengan taburan gula halus.', 'price' => 28000, 'stock' => 30],

            // Kue & Pastry
            ['category' => 'kue-pastry', 'name' => 'Croissant Butter', 'description' => 'Croissant renyah berlapis dengan mentega premium.', 'price' => 20000, 'stock' => 30],
            ['category' => 'kue-pastry', 'name' => 'Danish Pastry', 'description' => 'Pastry berlapis dengan selai buah segar.', 'price' => 22000, 'stock' => 25],
            ['category' => 'kue-pastry', 'name' => 'Brownies Panggang', 'description' => 'Brownies cokelat padat dan fudgy.', 'price' => 30000, 'stock' => 20],
            ['category' => 'kue-pastry', 'name' => 'Red Velvet Cake (Slice)', 'description' => 'Potongan kue red velvet dengan cream cheese.', 'price' => 35000, 'stock' => 15],
            ['category' => 'kue-pastry', 'name' => 'Eclair Cokelat', 'description' => 'Choux pastry dengan isian krim cokelat.', 'price' => 18000, 'stock' => 25],

            // Cookies & Camilan
            ['category' => 'cookies-camilan', 'name' => 'Chocolate Chip Cookies', 'description' => 'Cookies renyah dengan chocolate chip.', 'price' => 15000, 'stock' => 50],
            ['category' => 'cookies-camilan', 'name' => 'Donat Gula', 'description' => 'Donat empuk dengan taburan gula halus.', 'price' => 10000, 'stock' => 40],
            ['category' => 'cookies-camilan', 'name' => 'Nastar Selai Nanas', 'description' => 'Kue nastar lembut dengan selai nanas.', 'price' => 45000, 'stock' => 20],
            ['category' => 'cookies-camilan', 'name' => 'Pisang Goreng Keju', 'description' => 'Pisang goreng renyah dengan taburan keju.', 'price' => 12000, 'stock' => 35],
            ['category' => 'cookies-camilan', 'name' => 'Churros Cinnamon', 'description' => 'Churros renyah dengan gula kayu manis.', 'price' => 20000, 'stock' => 30],

            // Minuman
            ['category' => 'minuman', 'name' => 'Kopi Susu Gula Aren', 'description' => 'Es kopi susu segar dengan gula aren.', 'price' => 22000, 'stock' => 100],
            ['category' => 'minuman', 'name' => 'Matcha Latte', 'description' => 'Matcha premium dengan susu segar.', 'price' => 25000, 'stock' => 80],
            ['category' => 'minuman', 'name' => 'Cokelat Hangat', 'description' => 'Minuman cokelat hangat kental dan creamy.', 'price' => 20000, 'stock' => 70],
            ['category' => 'minuman', 'name' => 'Teh Tarik', 'description' => 'Teh tarik khas dengan foam lembut.', 'price' => 15000, 'stock' => 90],
            ['category' => 'minuman', 'name' => 'Jus Jeruk Segar', 'description' => 'Jus jeruk murni diperas segar.', 'price' => 18000, 'stock' => 60],
        ];

        foreach ($products as $item) {
            $category = Category::where('slug', $item['category'])->first();

            if ($category) {
                Product::firstOrCreate(
                    ['name' => $item['name']],
                    [
                        'category_id' => $category->id,
                        'description' => $item['description'],
                        'price' => $item['price'],
                        'stock' => $item['stock'],
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}
