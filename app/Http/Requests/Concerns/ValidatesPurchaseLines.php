<?php

namespace App\Http\Requests\Concerns;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\Validation\Validator;

trait ValidatesPurchaseLines
{
    /**
     * @return array<string, mixed>
     */
    protected function purchaseLineRules(?int $ignorePurchaseId = null): array
    {
        return [
            'supplier_id' => ['required', 'integer', 'exists:suppliers,id'],
            'order_date' => ['required', 'date', 'before_or_equal:today'],
            'reference' => [
                'required',
                'string',
                'max:255',
                $ignorePurchaseId === null
                    ? 'unique:purchases,reference'
                    : 'unique:purchases,reference,'.$ignorePurchaseId,
            ],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:1'],
            'items.*.unit_cost' => ['nullable', 'integer', 'min:1'],
        ];
    }

    protected function validatePurchaseBusinessRules(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $supplier = Supplier::query()->find($this->integer('supplier_id'));

            if ($supplier === null || ! $supplier->is_active) {
                $validator->errors()->add('supplier_id', 'Select an active supplier.');
            }

            $lines = collect($this->input('items', []))
                ->filter(fn (mixed $item): bool => is_array($item) && ! empty($item['product_id']));

            if ($lines->isEmpty()) {
                $validator->errors()->add('items', 'At least one purchase line is required.');

                return;
            }

            $productIds = $lines->pluck('product_id')->map(fn (mixed $id): int => (int) $id);
            $products = Product::query()->whereKey($productIds)->get()->keyBy('id');

            foreach ($lines as $index => $line) {
                $product = $products->get((int) $line['product_id']);

                if ($product === null || ! $product->is_active) {
                    $validator->errors()->add("items.{$index}.product_id", 'Select an active product.');
                }

                if (empty($line['quantity']) || (int) $line['quantity'] < 1) {
                    $validator->errors()->add("items.{$index}.quantity", 'Quantity must be at least 1.');
                }

                if (empty($line['unit_cost']) || (int) $line['unit_cost'] < 1) {
                    $validator->errors()->add("items.{$index}.unit_cost", 'Unit cost must be at least 1 MMK.');
                }
            }
        });
    }
}
