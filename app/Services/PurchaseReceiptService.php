<?php

namespace App\Services;

use App\Enums\MovementDirection;
use App\Enums\MovementSourceType;
use App\Enums\MovementType;
use App\Enums\PurchaseStatus;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseReceiptService
{
    public function receive(Purchase $purchase, int $receivedBy): Purchase
    {
        return DB::transaction(function () use ($purchase, $receivedBy): Purchase {
            $purchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);

            if ($purchase->status !== PurchaseStatus::Draft) {
                return $purchase->load(['supplier', 'items.product']);
            }

            $purchase->load('items');
            if ($purchase->items->isEmpty()) {
                throw ValidationException::withMessages(['items' => 'A purchase must contain at least one item.']);
            }

            $productIds = $purchase->items->pluck('product_id')->unique()->all();
            $products = Product::query()->whereKey($productIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($purchase->items as $item) {
                $product = $products->get($item->product_id);
                if ($product === null || ! $product->is_active) {
                    throw ValidationException::withMessages(['items' => 'A product on this purchase is no longer available.']);
                }

                StockMovement::query()->create([
                    'product_id' => $product->id,
                    'purchase_id' => $purchase->id,
                    'type' => MovementType::Receipt,
                    'direction' => MovementDirection::In,
                    'source_type' => MovementSourceType::Purchase,
                    'quantity' => $item->quantity,
                    'movement_date' => now()->toDateString(),
                    'posted_by' => $receivedBy,
                    'reason' => $purchase->reference,
                ]);

                $product->increment('current_quantity', $item->quantity);
            }

            $purchase->forceFill([
                'status' => PurchaseStatus::Received,
                'received_date' => now()->toDateString(),
                'received_by' => $receivedBy,
            ])->save();

            return $purchase->load(['supplier', 'items.product']);
        });
    }
}
