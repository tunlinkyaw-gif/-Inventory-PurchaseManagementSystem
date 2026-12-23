<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Owner', 'email' => 'owner@example.com', 'role' => UserRole::Owner, 'password' => 'password']);
        User::factory()->create(['name' => 'Staff One', 'email' => 'staff1@example.com', 'role' => UserRole::Staff, 'password' => 'password']);
        User::factory()->create(['name' => 'Staff Two', 'email' => 'staff2@example.com', 'role' => UserRole::Staff, 'password' => 'password']);

        $suppliers = [
            ['name' => 'Mandalay Supplies'],
            ['name' => 'Yangon Office Goods'],
        ];
        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        $categories = collect(['Notebooks', 'Pens', 'Folders'])->map(fn (string $name) => Category::create(['name' => $name]));
        foreach ([
            ['category_id' => $categories[0]->id, 'sku' => 'NB-001', 'name' => 'Notebooks', 'low_stock_threshold' => 10],
            ['category_id' => $categories[1]->id, 'sku' => 'PN-001', 'name' => 'Pens', 'low_stock_threshold' => 20],
            ['category_id' => $categories[2]->id, 'sku' => 'FL-001', 'name' => 'Folders', 'low_stock_threshold' => 10],
        ] as $product) {
            Product::create($product);
        }
    }
}
