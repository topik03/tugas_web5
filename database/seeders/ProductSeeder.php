<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Kaos Premium Cotton',
                'description' => 'Kaos berkualitas tinggi dengan bahan cotton premium',
                'price' => 150000,
                'original_price' => 300000,
                'discount' => 50,
                'category' => 'Fashion',
                'icon' => '👕',
                'stock' => 100,
                'is_promo' => true
            ],
            [
                'name' => 'Smartphone Latest Gen',
                'description' => 'Smartphone terbaru dengan teknologi canggih',
                'price' => 3500000,
                'original_price' => null,
                'discount' => 0,
                'category' => 'Elektronik',
                'icon' => '📱',
                'stock' => 50,
                'is_promo' => false
            ],
            [
                'name' => 'Smartwatch Sport',
                'description' => 'Smartwatch untuk aktivitas olahraga',
                'price' => 1200000,
                'original_price' => 2000000,
                'discount' => 40,
                'category' => 'Elektronik',
                'icon' => '⌚',
                'stock' => 75,
                'is_promo' => true
            ],
            [
                'name' => 'Sepatu Running Pro',
                'description' => 'Sepatu lari profesional untuk performa maksimal',
                'price' => 850000,
                'original_price' => 1200000,
                'discount' => 30,
                'category' => 'Olahraga',
                'icon' => '👟',
                'stock' => 60,
                'is_promo' => true
            ],
            [
                'name' => 'Headphone Wireless',
                'description' => 'Headphone nirkabel dengan kualitas suara premium',
                'price' => 480000,
                'original_price' => 800000,
                'discount' => 40,
                'category' => 'Elektronik',
                'icon' => '🎧',
                'stock' => 90,
                'is_promo' => true
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
