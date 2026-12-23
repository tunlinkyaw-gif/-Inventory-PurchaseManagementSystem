<?php

namespace App\Services;

use App\Enums\PurchaseStatus;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    /**
     * @param  array{reference: string, supplier_id: int, order_date: string, items: array<int, array<string, mixed>>}  $data
     */
    public function createDraft(array $data, User $user): Purchase
    {
        return DB::transaction(function () use ($data, $user): Purchase {
            $items = $this->normalizedItems($data['items']);

            $purchase = Purchase::query()->create([
                'reference' => $data['reference'],
                'supplier_id' => $data['supplier_id'],
                'created_by' => $user->id,
                'order_date' => $data['order_date'],
                'status' => PurchaseStatus::Draft,
                'total_amount' => $this->totalAmount($items),
            ]);

            $this->syncItems($purchase, $items);

            return $purchase;
        });
    }

    /**
     * @param  array{reference: string, supplier_id: int, order_date: string, items: array<int, array<string, mixed>>}  $data
     */
    public function updateDraft(Purchase $purchase, array $data): Purchase
    {
        return DB::transaction(function () use ($purchase, $data): Purchase {
            $items = $this->normalizedItems($data['items']);

            $purchase->update([
                'reference' => $data['reference'],
                'supplier_id' => $data['supplier_id'],
                'order_date' => $data['order_date'],
                'total_amount' => $this->totalAmount($items),
            ]);

            $purchase->items()->delete();
            $this->syncItems($purchase, $items);

            return $purchase->refresh();
        });
    }

    public function cancel(Purchase $purchase): void
    {
        $purchase->update(['status' => PurchaseStatus::Cancelled]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return Collection<int, array{product_id: int, quantity: int, unit_cost: int, line_total: int}>
     */
    private function normalizedItems(array $items): Collection
    {
        return collect($items)
            ->filter(fn (array $item): bool => ! empty($item['product_id']))
            ->map(function (array $item): array {
                $quantity = (int) $item['quantity'];
                $unitCost = (int) $item['unit_cost'];

                return [
                    'product_id' => (int) $item['product_id'],
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'line_total' => $quantity * $unitCost,
                ];
            })
            ->values();
    }

    /**
     * @param  Collection<int, array{product_id: int, quantity: int, unit_cost: int, line_total: int}>  $items
     */
    private function syncItems(Purchase $purchase, Collection $items): void
    {
        foreach ($items as $item) {
            $purchase->items()->create($item);
        }
    }

    /**
     * @param  Collection<int, array{product_id: int, quantity: int, unit_cost: int, line_total: int}>  $items
     */
    private function totalAmount(Collection $items): int
    {
        return $items->sum('line_total');
    }
}
