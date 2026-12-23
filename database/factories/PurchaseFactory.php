<?php

namespace Database\Factories;

use App\Enums\PurchaseStatus;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Purchase>
 */
class PurchaseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference' => fake()->unique()->bothify('PO-####'),
            'supplier_id' => Supplier::factory(),
            'created_by' => User::factory(),
            'order_date' => now()->toDateString(),
            'status' => PurchaseStatus::Draft,
            'total_amount' => 0,
        ];
    }
}
