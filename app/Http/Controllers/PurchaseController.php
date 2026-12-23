<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePurchaseRequest;
use App\Http\Requests\UpdatePurchaseRequest;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Services\PurchaseReceiptService;
use App\Services\PurchaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function __construct(
        private PurchaseService $purchases,
        private PurchaseReceiptService $receipts,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Purchase::class);

        $purchases = Purchase::query()
            ->with('supplier')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->string('q')->trim()->isNotEmpty(), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->trim().'%';
                $query->where('reference', 'like', $search);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('purchases.index', compact('purchases'));
    }

    public function create(): View
    {
        return view('purchases.create', $this->formData());
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        $purchase = $this->purchases->createDraft($request->validated(), $request->user());

        return redirect()->route('purchases.show', $purchase)->with('status', 'Draft purchase created.');
    }

    public function show(Purchase $purchase): View
    {
        $purchase->load(['supplier', 'items.product', 'creator', 'receiver']);

        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase): View
    {
        $this->authorize('update', $purchase);
        $purchase->load('items');

        return view('purchases.edit', [
            ...$this->formData(),
            'purchase' => $purchase,
        ]);
    }

    public function update(UpdatePurchaseRequest $request, Purchase $purchase): RedirectResponse
    {
        $this->purchases->updateDraft($purchase, $request->validated());

        return redirect()->route('purchases.show', $purchase)->with('status', 'Draft purchase updated.');
    }

    public function receive(Request $request, Purchase $purchase): RedirectResponse
    {
        $this->authorize('receive', $purchase);
        $this->receipts->receive($purchase, $request->user()->id);

        return redirect()->route('purchases.show', $purchase)->with('status', 'Purchase received.');
    }

    public function cancel(Purchase $purchase): RedirectResponse
    {
        $this->authorize('cancel', $purchase);
        $this->purchases->cancel($purchase);

        return redirect()->route('purchases.show', $purchase)->with('status', 'Purchase cancelled.');
    }

    /**
     * @return array{suppliers: Collection<int, Supplier>, products: Collection<int, Product>}
     */
    private function formData(): array
    {
        return [
            'suppliers' => Supplier::query()->active()->orderBy('name')->get(),
            'products' => Product::query()->active()->orderBy('name')->get(),
        ];
    }
}
