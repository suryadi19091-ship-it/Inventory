<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\InventoryTransaction;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tokoku.com',
            'password' => Hash::make('password'),
        ]);

        // Create Categories
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik dan gadget terbaru',
                'is_active' => true,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Pakaian dan aksesoris trendy',
                'is_active' => true,
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'description' => 'Aneka makanan dan minuman lezat',
                'is_active' => true,
            ],
            [
                'name' => 'Kesehatan',
                'slug' => 'kesehatan',
                'description' => 'Produk kesehatan dan kecantikan',
                'is_active' => true,
            ],
            [
                'name' => 'Rumah Tangga',
                'slug' => 'rumah-tangga',
                'description' => 'Perlengkapan rumah tangga berkualitas',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            // Elektronik
            [
                'category_id' => 1,
                'name' => 'Wireless Earbuds Pro',
                'slug' => 'wireless-earbuds-pro',
                'description' => 'Earbuds wireless dengan noise cancellation, bass yang deep, dan battery life hingga 24 jam.',
                'price' => 599000,
                'stock' => 50,
                'min_stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Smart Watch Series X',
                'slug' => 'smart-watch-series-x',
                'description' => 'Smartwatch dengan fitur health monitoring, GPS, dan water resistant.',
                'price' => 1299000,
                'stock' => 25,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Portable Bluetooth Speaker',
                'slug' => 'portable-bluetooth-speaker',
                'description' => 'Speaker bluetooth portable dengan suara jernih dan bass yang kuat.',
                'price' => 349000,
                'stock' => 3,
                'min_stock' => 5,
                'is_active' => true,
            ],
            // Fashion
            [
                'category_id' => 2,
                'name' => 'Kaos Premium Cotton',
                'slug' => 'kaos-premium-cotton',
                'description' => 'Kaos berbahan cotton premium, nyaman dipakai sehari-hari.',
                'price' => 149000,
                'stock' => 100,
                'min_stock' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Jaket Hoodie Unisex',
                'slug' => 'jaket-hoodie-unisex',
                'description' => 'Jaket hoodie stylish untuk pria dan wanita.',
                'price' => 299000,
                'stock' => 45,
                'min_stock' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Topi Snapback Original',
                'slug' => 'topi-snapback-original',
                'description' => 'Topi snapback dengan design modern.',
                'price' => 125000,
                'stock' => 60,
                'min_stock' => 15,
                'is_active' => true,
            ],
            // Makanan & Minuman
            [
                'category_id' => 3,
                'name' => 'Kopi Arabica Premium 250gr',
                'slug' => 'kopi-arabica-premium',
                'description' => 'Kopi arabica pilihan dari dataran tinggi Indonesia.',
                'price' => 85000,
                'stock' => 75,
                'min_stock' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Cokelat Dark 70% Cacao',
                'slug' => 'cokelat-dark-70',
                'description' => 'Cokelat dark premium dengan 70% cacao.',
                'price' => 55000,
                'stock' => 40,
                'min_stock' => 10,
                'is_active' => true,
            ],
            // Kesehatan
            [
                'category_id' => 4,
                'name' => 'Vitamin C 1000mg',
                'slug' => 'vitamin-c-1000mg',
                'description' => 'Suplemen vitamin C untuk menjaga daya tahan tubuh.',
                'price' => 125000,
                'stock' => 0,
                'min_stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Hand Sanitizer 500ml',
                'slug' => 'hand-sanitizer-500ml',
                'description' => 'Hand sanitizer dengan kandungan alkohol 75%.',
                'price' => 45000,
                'stock' => 150,
                'min_stock' => 30,
                'is_active' => true,
            ],
            // Rumah Tangga
            [
                'category_id' => 5,
                'name' => 'Set Panci Stainless Steel',
                'slug' => 'set-panci-stainless',
                'description' => 'Set panci berkualitas tinggi dari stainless steel.',
                'price' => 450000,
                'stock' => 15,
                'min_stock' => 5,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Lampu LED Smart WiFi',
                'slug' => 'lampu-led-smart-wifi',
                'description' => 'Lampu LED pintar yang bisa dikontrol via smartphone.',
                'price' => 185000,
                'stock' => 35,
                'min_stock' => 10,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Create initial stock transaction
            if ($product->stock > 0) {
                InventoryTransaction::create([
                    'product_id' => $product->id,
                    'type' => 'in',
                    'quantity' => $product->stock,
                    'notes' => 'Stok awal'
                ]);
            }
        }

        $this->command->info('Seeding completed!');
        $this->command->info('Admin Login: admin@tokoku.com / password');
    }
}
