<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'fa-laptop'],
            ['name' => 'Fashion', 'slug' => 'fashion', 'icon' => 'fa-shirt'],
            ['name' => 'Home & Living', 'slug' => 'home-living', 'icon' => 'fa-couch'],
            ['name' => 'Books', 'slug' => 'books', 'icon' => 'fa-book'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Demo Products
        $products = [
            [
                'name' => 'Premium Watch X1',
                'category_id' => 1,
                'price' => 199.00,
                'stock' => 50,
                'description' => 'A very premium watch for modern people.',
                'featured' => true
            ],
            [
                'name' => 'Wireless Headphones',
                'category_id' => 1,
                'price' => 299.00,
                'stock' => 30,
                'description' => 'Best noise cancelling headphones.',
                'featured' => true
            ],
            [
                'name' => 'Modern Sofa',
                'category_id' => 3,
                'price' => 499.00,
                'stock' => 10,
                'description' => 'Comfortable and stylish sofa for your living room.',
                'featured' => false
            ]
        ];

        foreach ($products as $prod) {
            $prod['slug'] = Str::slug($prod['name']);
            Product::create($prod);
        }
    }
}
