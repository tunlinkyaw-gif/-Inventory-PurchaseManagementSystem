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

class StockService
{
    public function issue(int $productId, int $quantity, int $postedBy, string $reason): void
    {
        DB::transaction(function () use ($productId, $quantity, $postedBy, $reason): void {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);

            if ($product->current_quantity < $quantity) {
                throw ValidationException::withMessages(['quantity' => 'Not enough stock.']);
            }

            $this->post($product, MovementType::Issue, MovementDirection::Out, $quantity, $postedBy, MovementSourceType::Manual, null, $reason);
            $product->decrement('current_quantity', $quantity);
        });
    }

    public function opening(int $productId, int $quantity, int $postedBy, ?string $reason = null): void
    {
        DB::transaction(function () use ($productId, $quantity, $postedBy, $reason): void {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);

            if ($product->current_quantity !== 0) {
                throw ValidationException::withMessages(['quantity' => 'Opening stock can only be posted when quantity is zero.']);
            }

            $this->post($product, MovementType::Opening, MovementDirection::In, $quantity, $postedBy, MovementSourceType::Manual, null, $reason);
            $product->increment('current_quantity', $quantity);
        });
    }

    public function count(int $productId, int $countedQuantity, int $postedBy, string $reason): void
    {
        DB::transaction(function () use ($productId, $countedQuantity, $postedBy, $reason): void {
            $product = Product::query()->lockForUpdate()->findOrFail($productId);
            $difference = $countedQuantity - $product->current_quantity;

            if ($difference === 0) {
                throw ValidationException::withMessages(['quantity' => 'Counted quantity matches current stock. No adjustment is required.']);
            }

            $direction = $difference > 0 ? MovementDirection::In : MovementDirection::Out;
            $this->post($product, MovementType::Count, $direction, abs($difference), $postedBy, MovementSourceType::Manual, null, $reason);
            $product->update(['current_quantity' => $countedQuantity]);
        });
    }

    public function receive(Purchase $purchase, int $receivedBy): void
    {
        DB::transaction(function () use ($purchase, $receivedBy): void {
            $purchase = Purchase::query()->lockForUpdate()->findOrFail($purchase->id);

            if ($purchase->status !== PurchaseStatus::Draft) {
                return;
            }

            $purchase->load('items');
            $productIds = $purchase->items->pluck('product_id')->all();
            $products = Product::query()->whereKey($productIds)->lockForUpdate()->get()->keyBy('id');

            foreach ($purchase->items as $item) {
                $product = $products->get($item->product_id);

                if ($product === null) {
                    throw ValidationException::withMessages(['items' => 'A product on this purchase is no longer available.']);
                }

                $this->post($product, MovementType::Receipt, MovementDirection::In, $item->quantity, $receivedBy, MovementSourceType::Purchase, $purchase->id, $purchase->reference);
                $product->increment('current_quantity', $item->quantity);
            }

            $purchase->forceFill([
                'status' => PurchaseStatus::Received,
                'received_date' => now()->toDateString(),
                'received_by' => $receivedBy,
            ])->save();
        });
    }

    private function post(
        Product $product,
        MovementType $type,
        MovementDirection $direction,
        int $quantity,
        int $postedBy,
        MovementSourceType $sourceType,
        ?int $purchaseId = null,
        ?string $reason = null,
    ): void {
        StockMovement::query()->create([
            'product_id' => $product->id,
            'purchase_id' => $purchaseId,
            'type' => $type,
            'direction' => $direction,
            'source_type' => $sourceType,
            'quantity' => $quantity,
            'movement_date' => now()->toDateString(),
            'posted_by' => $postedBy,
            'reason' => $reason,
        ]);
    }
}
