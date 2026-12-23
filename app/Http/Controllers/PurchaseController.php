<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseStatus;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(): View
    {
        $purchases = Purchase::with('supplier')->latest()->paginate(20);

        return view('purchases.index', compact('purchases'));
    }

    public function create(): View
    {
        return view('purchases.create', [
            'suppliers' => Supplier::where('is_active', true)->orderBy('name')->get(),
            'products' => Product::where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $items = collect($data['items'])->filter(fn (array $item) => ! empty($item['product_id']))->map(fn (array $item) => [
            'product_id' => (int) $item['product_id'],
            'quantity' => (int) $item['quantity'],
            'unit_cost' => (int) $item['unit_cost'],
        ]);
        if ($items->isEmpty()) {
            throw ValidationException::withMessages(['items' => 'At least one purchase line is required.']);
        }

        $purchase = Purchase::create([
            'reference' => $data['reference'],
            'supplier_id' => $data['supplier_id'],
            'created_by' => $request->user()->id,
            'order_date' => $data['order_date'],
            'status' => PurchaseStatus::Draft,
            'total_amount' => $items->sum(fn (array $item) => $item['quantity'] * $item['unit_cost']),
        ]);

        foreach ($items as $item) {
            $purchase->items()->create([...$item, 'line_total' => $item['quantity'] * $item['unit_cost']]);
        }

        return redirect()->route('purchases.index')->with('status', 'Draft purchase created.');
    }

    public function receive(Purchase $purchase, StockService $stock): RedirectResponse
    {
        $this->authorize('receive', $purchase);
        $stock->receive($purchase);

        return back()->with('status', 'Purchase received.');
    }

    public function cancel(Purchase $purchase): RedirectResponse
    {
        $this->authorize('cancel', $purchase);
        $purchase->update(['status' => PurchaseStatus::Cancelled]);

        return back()->with('status', 'Purchase cancelled.');
    }
}
