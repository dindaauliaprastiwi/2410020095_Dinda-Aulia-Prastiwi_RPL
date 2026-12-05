<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@halwa.test'],
            ['name' => 'Pemilik Halwa Bakery', 'password' => 'password', 'role' => 'owner']
        );

        User::updateOrCreate(
            ['email' => 'kasir@halwa.test'],
            ['name' => 'Kasir Halwa Bakery', 'password' => 'password', 'role' => 'cashier']
        );

        $category = Category::firstOrCreate(['name' => 'Roti']);
        $cake = Category::firstOrCreate(['name' => 'Kue']);
        $snack = Category::firstOrCreate(['name' => 'Camilan']);

        $products = [
            [$category->id, 'Roti Cokelat', 'Roti isi cokelat', 8000, 30],
            [$category->id, 'Roti Keju', 'Roti dengan isian keju', 9000, 25],
            [$category->id, 'Roti Pisang', 'Roti isi pisang', 8500, 20],
            [$cake->id, 'Brownies Cokelat', 'Brownies potong', 12000, 15],
            [$cake->id, 'Donat Gula', 'Donat tabur gula', 5000, 40],
            [$snack->id, 'Pastel', 'Pastel isi sayur', 4000, 30],
        ];

        foreach ($products as [$categoryId, $name, $description, $price, $stock]) {
            Product::firstOrCreate(
                ['name' => $name],
                ['category_id' => $categoryId, 'description' => $description, 'price' => $price, 'stock' => $stock, 'is_active' => true]
            );
        }
    }
}
