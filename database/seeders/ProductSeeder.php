<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'slug' => 'spicy-tori-paitan',
                'title' => 'Spicy Tori Paitan',
                'description' => 'Ramen ayam dengan kuah ayam yang kaya dan minyak cabai pedas, daging chashu yang lembut, dan bawang daun segar.',
                'price' => 20000,
                'image' => '/frontend/images/tori paitan.jpg',
                'category' => 'Ramen',
                'tags' => ['Hot', 'Spicy', 'Signature'],
                'addons' => [
                    ['name' => 'Onsen Egg', 'price' => 5000],
                    ['name' => 'Karage', 'price' => 10000],
                    ['name' => 'Wakame', 'price' => 5000],
                    ['name' => 'Gyoza', 'price' => 10000],
                ],
            ],
            [
                'slug' => 'miso-shoyu-ramen',
                'title' => 'Miso Shoyu Ramen',
                'description' => 'Ramen dengan kuah miso dan soy yang lezat, disertai dengan batang bambu, rumput laut, dan telur rebus.',
                'price' => 22000,
                'image' => '/frontend/images/shoyu_ramen.jpg',
                'category' => 'Ramen',
                'tags' => ['Umami', 'Comfort'],
                'addons' => [
                    ['name' => 'Extra Noodles and broth', 'price' => 10000],
                    ['name' => 'Chashu', 'price' => 10000],
                    ['name' => 'Onsen Egg', 'price' => 5000],
                ],
            ],
            [
                'slug' => 'salmon-avocado-sushi',
                'title' => 'Salmon Avocado Sushi',
                'description' => 'Potongan salmon segar yang dilapis dengan avocado kental dan nasi sushi.',
                'price' => 32000,
                'image' => '/frontend/images/avocado_sushi.jpg',
                'category' => 'Sushi',
                'tags' => ['Fresh', 'Light'],
                'addons' => [
                    ['name' => 'Extra Wasabi', 'price' => 5000],
                    ['name' => 'Pickled Ginger', 'price' => 4000],
                    ['name' => 'kuah Miso', 'price' => 12000],
                ],
            ],
            [
                'slug' => 'tuna-spicy-roll',
                'title' => 'Tuna Spicy Roll',
                'description' => 'Tuna pedas, irisan tempura renyah, dan saus kental dalam setiap gigitan.',
                'price' => 39000,
                'image' => '/frontend/images/spicy_sushi.jpg',
                'category' => 'Sushi',
                'tags' => ['Spicy', 'Crunchy'],
                'addons' => [
                    ['name' => 'Extra Spicy Sauce', 'price' => 7000],
                    ['name' => 'Nori Wrap', 'price' => 5000],
                ],
            ],
            [
                'slug' => 'shoku-combo-platter',
                'title' => 'Shoku Combo Platter',
                'description' => 'Paket ramen, yakitori, and sushi dalam satu set.',
                'price' => 150000,
                'image' => '/frontend/images/platter.jpg',
                'category' => 'Platters',
                'tags' => ['Share', 'Value'],
                'addons' => [
                    ['name' => 'Extra Salad', 'price' => 12000],
                    ['name' => 'Mini Dessert', 'price' => 15000],
                ],
            ],
            [
                'slug' => 'tempura-deluxe',
                'title' => 'Tempura Deluxe',
                'description' => 'Udang dan sayuran tempura yang disajikan dengan saus celup rumahan.',
                'price' => 48000,
                'image' => '/frontend/images/tempura.jpg',
                'category' => 'Platters',
                'tags' => ['Crispy', 'Sharing'],
                'addons' => [
                    ['name' => 'Spicy Mayo', 'price' => 6000],
                    ['name' => 'Extra Shrimp', 'price' => 18000],
                ],
            ],
            [
                'slug' => 'matcha-latte',
                'title' => 'Matcha Latte',
                'description' => 'Matcha latte kental dengan sedikit manis dan seni latte.',
                'price' => 24000,
                'image' => '/frontend/images/matcha.jpg',
                'category' => 'Drinks',
                'tags' => ['Smooth', 'Refreshing'],
                'addons' => [
                    ['name' => 'Soy Milk', 'price' => 5000],
                    ['name' => 'Extra Foam', 'price' => 4000],
                ],
            ],
            [
                'slug' => 'yuzu-cooler',
                'title' => 'Yuzu Cooler',
                'description' => 'Minuman yuzu citrus dengan mint dan soda berkarbonasi.',
                'price' => 29000,
                'image' => '/frontend/images/yuzu.jpg',
                'category' => 'Drinks',
                'tags' => ['Zesty', 'Iced'],
                'addons' => [
                    ['name' => 'Extra Mint', 'price' => 4000],
                    ['name' => 'Lychee Jelly', 'price' => 9000],
                ],
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
