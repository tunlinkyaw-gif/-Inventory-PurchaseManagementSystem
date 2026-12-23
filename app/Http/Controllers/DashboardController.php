<?php

namespace App\Http\Controllers;

use App\Enums\PurchaseStatus;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\StockMovement;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'productCount' => Product::query()->active()->count(),
            'lowStockCount' => Product::query()->active()->lowStock()->count(),
            'draftCount' => Purchase::query()->where('status', PurchaseStatus::Draft)->count(),
            'lowStockProducts' => Product::query()->with('category')->active()->lowStock()->orderBy('name')->limit(8)->get(),
            'recentMovements' => StockMovement::query()->with(['product', 'poster'])->latest('created_at')->limit(8)->get(),
        ]);
    }
}
