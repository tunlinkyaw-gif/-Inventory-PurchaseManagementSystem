<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function stock(Request $request): View
    {
        $products = Product::query()
            ->with('category')
            ->when($request->string('q')->trim()->isNotEmpty(), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->trim().'%';
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', $search)->orWhere('sku', 'like', $search);
                });
            })
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('reports.stock', compact('products'));
    }

    public function lowStock(): View
    {
        $products = Product::query()
            ->with('category')
            ->active()
            ->lowStock()
            ->orderBy('name')
            ->paginate(25);

        return view('reports.low-stock', compact('products'));
    }

    public function movements(Request $request): View
    {
        $movements = StockMovement::query()
            ->with(['product', 'poster', 'purchase'])
            ->when($request->filled('product_id'), fn ($query) => $query->where('product_id', $request->integer('product_id')))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->string('type')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('movement_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('movement_date', '<=', $request->date('to')))
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('reports.movements', [
            'movements' => $movements,
            'products' => Product::query()->orderBy('name')->get(),
        ]);
    }

    public function purchases(Request $request): View
    {
        $purchases = Purchase::query()
            ->received()
            ->with('supplier')
            ->when($request->filled('supplier_id'), fn ($query) => $query->where('supplier_id', $request->integer('supplier_id')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('received_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('received_date', '<=', $request->date('to')))
            ->latest('received_date')
            ->paginate(25)
            ->withQueryString();

        $totalAmount = Purchase::query()
            ->received()
            ->when($request->filled('supplier_id'), fn ($query) => $query->where('supplier_id', $request->integer('supplier_id')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('received_date', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('received_date', '<=', $request->date('to')))
            ->sum('total_amount');

        return view('reports.purchases', [
            'purchases' => $purchases,
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'totalAmount' => $totalAmount,
        ]);
    }
}
