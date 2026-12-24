<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = DB::table('categories')
            ->pluck('id', 'name');

        if ($categories->isEmpty()) {
            throw new \RuntimeException(
                'Belum ada kategori. Jalankan CategorySeeder terlebih dahulu.'
            );
        }

        $products = [

            // =========================
            // ROTI JADOEL
            // =========================

            [
                'name' => 'Berry Custard Bun',
                'category' => 'Roti Jadoel',
                'description' => 'Roti lembut dengan isian custard yang creamy. Dilengkapi topping buah beri yang memberikan perpaduan rasa manis dan sedikit asam. Cocok dinikmati sebagai camilan di waktu santai.',
                'price' => 18000,
                'stock' => 25,
                'image' => 'images/products/Berry Custard Bun in Clear Wrap.png',
            ],
            [
                'name' => 'Butter Cheese Bread',
                'category' => 'Roti Jadoel',
                'description' => 'Roti lembut dengan perpaduan mentega dan keju yang gurih. Memiliki tekstur empuk dengan rasa yang nikmat di setiap gigitan. Pilihan sederhana untuk menemani sarapan maupun waktu santai.',
                'price' => 9000,
                'stock' => 20,
                'image' => 'images/products/butter cheese.png',
            ],
            [
                'name' => 'Cheese Bolognese Bread',
                'category' => 'Roti Jadoel',
                'description' => 'Roti dengan isian saus bolognese yang kaya rasa. Dipadukan dengan keju untuk memberikan cita rasa gurih dan creamy. Cocok bagi kamu yang menyukai camilan bercita rasa savory.',
                'price' => 9000,
                'stock' => 20,
                'image' => 'images/products/cheese bolognese.png',
            ],
            [
                'name' => 'Chocolate Bread',
                'category' => 'Roti Jadoel',
                'description' => 'Roti lembut dengan cita rasa cokelat yang nikmat. Memiliki perpaduan tekstur empuk dan rasa manis yang pas. Cocok dinikmati bersama susu atau minuman favoritmu.',
                'price' => 16000,
                'stock' => 25,
                'image' => 'images/products/Chocolate Bread Bakery Promo.png',
            ],
            [
                'name' => 'Chocolate Swirl Bun',
                'category' => 'Roti Jadoel',
                'description' => 'Roti empuk dengan motif cokelat yang melingkar cantik. Perpaduan rasa roti dan cokelat memberikan sensasi manis di setiap gigitan. Pilihan tepat untuk pencinta roti manis.',
                'price' => 17000,
                'stock' => 20,
                'image' => 'images/products/Chocolate Swirl Bun in Pastel Bakery Setting.png',
            ],
            [
                'name' => 'Glazed Raisin Bun',
                'category' => 'Roti Jadoel',
                'description' => 'Roti manis dengan tambahan kismis yang memberikan rasa khas. Bagian atasnya dilengkapi lapisan glaze yang menambah cita rasa manis. Cocok sebagai teman sarapan atau camilan sore.',
                'price' => 15000,
                'stock' => 20,
                'image' => 'images/products/Glazed Raisin Bun in Clear Wrapping.png',
            ],
            [
                'name' => 'Chocolate Display Bread',
                'category' => 'Roti Jadoel',
                'description' => 'Roti cokelat dengan tampilan menarik dan menggugah selera. Menghadirkan cita rasa manis yang cocok untuk pencinta olahan cokelat. Nikmati sebagai camilan bersama keluarga atau teman.',
                'price' => 16000,
                'stock' => 20,
                'image' => 'images/products/Roemah Roti Chocolate Bread Display.png',
            ],

            // =========================
            // ROTI LILIT
            // =========================

            [
                'name' => 'Cranberry Cream Cheese Bread',
                'category' => 'Roti Lilit',
                'description' => 'Roti lembut dengan perpaduan cranberry dan cream cheese. Rasa buah yang sedikit asam berpadu dengan keju yang creamy. Menghasilkan kombinasi rasa yang seimbang dan lezat.',
                'price' => 15000,
                'stock' => 20,
                'image' => 'images/products/cranberry cream cheese.png',
            ],
            [
                'name' => 'Chocolate Braided Bun',
                'category' => 'Roti Lilit',
                'description' => 'Roti berbentuk kepang dengan cita rasa cokelat yang menggugah selera. Memiliki tekstur roti yang lembut dengan tampilan yang menarik. Cocok dinikmati sebagai camilan manis kapan saja.',
                'price' => 17000,
                'stock' => 20,
                'image' => 'images/products/Rich Chocolate Braided Bun in Wrap.png',
            ],
            [
                'name' => 'Green Swirl Bun',
                'category' => 'Roti Lilit',
                'description' => 'Roti dengan motif swirl berwarna hijau yang unik. Memiliki tekstur lembut dan tampilan yang menarik. Pilihan camilan yang cocok untuk menemani waktu santai.',
                'price' => 17000,
                'stock' => 20,
                'image' => 'images/products/Roemah Roti Green Swirl Bun.png',
            ],
            [
                'name' => 'Herb Cheese Bread Roll',
                'category' => 'Roti Lilit',
                'description' => 'Roti gulung dengan perpaduan keju dan sentuhan herbs. Memiliki cita rasa gurih dengan aroma yang khas. Cocok untuk kamu yang menyukai roti dengan rasa savory.',
                'price' => 17000,
                'stock' => 20,
                'image' => 'images/products/Wrapped Herb Cheese Bread Roll.png',
            ],

            // =========================
            // PASTRY
            // =========================

            [
                'name' => 'Chocolate-Drizzled Pastry',
                'category' => 'Pastry',
                'description' => 'Pastry dengan tekstur berlapis yang renyah. Dilengkapi siraman cokelat dan sentuhan mint yang memberikan aroma segar. Cocok untuk pencinta pastry dengan rasa manis.',
                'price' => 19000,
                'stock' => 15,
                'image' => 'images/products/Chocolate-Drizzled Pastry with Mint.png',
            ],
            [
                'name' => 'Golden Coconut Pastry',
                'category' => 'Pastry',
                'description' => 'Pastry dengan tampilan keemasan dan taburan kelapa. Menghadirkan perpaduan tekstur renyah dan cita rasa manis yang khas. Nikmat disantap sebagai teman minum teh.',
                'price' => 17000,
                'stock' => 15,
                'image' => 'images/products/Golden Coconut-Topped Pastry.png',
            ],
            [
                'name' => 'Golden Raisin Pastry',
                'category' => 'Pastry',
                'description' => 'Pastry dengan tekstur berlapis yang renyah dan menggugah selera. Dilengkapi isian kismis manis yang memberikan cita rasa khas. Cocok dinikmati sebagai camilan di berbagai kesempatan.',
                'price' => 16000,
                'stock' => 15,
                'image' => 'images/products/Golden Raisin-Filled Pastry in Clear Wrap.png',
            ],

            // =========================
            // COFFEE
            // =========================

            [
                'name' => 'Caramel Iced Coffee',
                'category' => 'Coffee',
                'description' => 'Kopi dingin dengan sentuhan rasa karamel yang manis. Dilengkapi lapisan foam creamy di bagian atas. Pilihan menyegarkan untuk menemani aktivitas harianmu.',
                'price' => 22000,
                'stock' => 30,
                'image' => 'images/products/Caramel Iced Coffee with Creamy Foam.png',
            ],
            [
                'name' => 'Coconut Latte',
                'category' => 'Coffee',
                'description' => 'Perpaduan latte dengan sentuhan rasa kelapa yang khas. Menghadirkan cita rasa creamy dengan aroma kelapa yang menyegarkan. Cocok dinikmati dalam keadaan dingin.',
                'price' => 15000,
                'stock' => 30,
                'image' => 'images/products/Coconut Latte with Fresh Coconut Accents.png',
            ],
            [
                'name' => 'Condensed Milk Iced Latte',
                'category' => 'Coffee',
                'description' => 'Latte dingin dengan tambahan susu kental manis. Menghasilkan perpaduan rasa kopi dan susu yang lembut. Pilihan tepat untuk pencinta minuman kopi bercita rasa manis.',
                'price' => 20000,
                'stock' => 30,
                'image' => 'images/products/Condensation-Kissed Iced Latte.png',
            ],

            // =========================
            // NON COFFEE
            // =========================

            [
                'name' => 'Iced Apple Tea',
                'category' => 'Non Coffee',
                'description' => 'Teh dingin dengan sentuhan rasa apel yang menyegarkan. Perpaduan teh dan buah menghasilkan rasa yang ringan. Cocok dinikmati saat cuaca panas.',
                'price' => 13000,
                'stock' => 25,
                'image' => 'images/products/Iced Apple Tea with Fresh Apples.png',
            ],
            [
                'name' => 'Iced Matcha Latte',
                'category' => 'Non Coffee',
                'description' => 'Minuman matcha dingin dengan perpaduan susu yang creamy. Memiliki cita rasa khas matcha yang lembut dan sedikit earthy. Cocok untuk pencinta minuman berbahan teh hijau.',
                'price' => 15000,
                'stock' => 25,
                'image' => 'images/products/Iced Matcha Latte with Matcha Powder.png',
            ],
            [
                'name' => 'Lychee Iced Tea',
                'category' => 'Non Coffee',
                'description' => 'Teh dingin dengan sentuhan rasa leci yang manis dan segar. Perpaduan teh dan buah menghasilkan rasa yang ringan. Cocok menjadi pilihan minuman saat cuaca panas.',
                'price' => 13000,
                'stock' => 25,
                'image' => 'images/products/Lychee Iced Tea Still Life.png',
            ],
            [
                'name' => 'Refreshing Lemon Iced Tea',
                'category' => 'Non Coffee',
                'description' => 'Teh dingin dengan perpaduan rasa lemon yang menyegarkan. Sentuhan rasa asam dan manis memberikan sensasi ringan. Cocok dinikmati kapan saja.',
                'price' => 13000,
                'stock' => 25,
                'image' => 'images/products/Refreshing Lemon Iced Tea Delight.png',
            ],
            [
                'name' => 'Refreshing Mango Iced Drink',
                'category' => 'Non Coffee',
                'description' => 'Minuman dingin dengan cita rasa mangga yang manis dan segar. Memiliki rasa buah yang ringan dan menyenangkan. Pilihan tepat untuk melepas dahaga.',
                'price' => 20000,
                'stock' => 25,
                'image' => 'images/products/Refreshing Mango Iced Drink Setup.png',
            ],
            [
                'name' => 'Thai Iced Tea',
                'category' => 'Non Coffee',
                'description' => 'Teh khas Thailand yang disajikan dalam keadaan dingin. Dipadukan dengan susu untuk menghasilkan rasa manis dan creamy. Cocok bagi kamu yang menyukai minuman teh dengan cita rasa khas.',
                'price' => 13000,
                'stock' => 25,
                'image' => 'images/products/Thai Iced Tea Product Display.png',
            ],

        ];

        foreach ($products as $product) {
            $categoryId = $categories->get($product['category']);

            if (!$categoryId) {
                throw new \RuntimeException(
                    "Kategori {$product['category']} belum tersedia."
                );
            }

            DB::table('products')->updateOrInsert(
                ['name' => $product['name']],
                [
                    'category_id' => $categoryId,
                    'slug' => Str::slug($product['name']),
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image' => $product['image'],
                    'is_available' => true,
                    'is_active' => true,
                    'updated_at' => now(),
                ]
            );
        }
    }
}
