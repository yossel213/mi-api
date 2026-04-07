<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop Pro 15"', 'price' => 1299.99, 'stock' => 50, 'category' => 'Electronics', 'description' => 'High-performance laptop'],
            ['name' => 'Wireless Mouse', 'price' => 29.99, 'stock' => 200, 'category' => 'Electronics', 'description' => 'Ergonomic wireless mouse'],
            ['name' => 'Mechanical Keyboard', 'price' => 89.99, 'stock' => 75, 'category' => 'Electronics', 'description' => 'RGB mechanical keyboard'],
            ['name' => 'USB-C Hub', 'price' => 49.99, 'stock' => 100, 'category' => 'Electronics', 'description' => '7-in-1 USB-C hub'],
            ['name' => 'Monitor 27"', 'price' => 399.99, 'stock' => 30, 'category' => 'Electronics', 'description' => '4K IPS monitor'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
