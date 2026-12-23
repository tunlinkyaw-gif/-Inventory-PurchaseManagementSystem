<?php

namespace App\Http\Controllers;

use App\Http\Requests\CountStockRequest;
use App\Http\Requests\IssueStockRequest;
use App\Http\Requests\OpeningStockRequest;
use App\Models\Product;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class StockController extends Controller
{
    public function create(): View
    {
        return view('stock.create', [
            'products' => Product::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function issue(IssueStockRequest $request, StockService $stock): RedirectResponse
    {
        $stock->issue(
            (int) $request->validated('product_id'),
            (int) $request->validated('quantity'),
            $request->user()->id,
            $request->validated('reason'),
        );

        return back()->with('status', 'Stock issued.');
    }

    public function opening(OpeningStockRequest $request, StockService $stock): RedirectResponse
    {
        $stock->opening(
            (int) $request->validated('product_id'),
            (int) $request->validated('quantity'),
            $request->user()->id,
            $request->validated('reason'),
        );

        return back()->with('status', 'Opening stock posted.');
    }

    public function count(CountStockRequest $request, StockService $stock): RedirectResponse
    {
        $stock->count(
            (int) $request->validated('product_id'),
            (int) $request->validated('quantity'),
            $request->user()->id,
            $request->validated('reason'),
        );

        return back()->with('status', 'Count adjustment posted.');
    }
}
