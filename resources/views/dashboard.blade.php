<x-app-layout>
    <div class="ds-page">
        <p class="text-[11px] text-neutral-500">Overview</p>
        <h1 class="mt-1 text-xl font-semibold">Welcome back</h1>

        <section class="mt-7 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <article class="ds-card p-5">
                <p class="text-xs text-neutral-500">Active products</p>
                <p class="mt-3 text-2xl font-semibold">{{ number_format($productCount) }}</p>
            </article>
            <article class="ds-card p-5">
                <p class="text-xs text-neutral-500">Open drafts</p>
                <p class="mt-3 text-2xl font-semibold">{{ number_format($draftCount) }}</p>
            </article>
            <article class="ds-card p-5">
                <p class="text-xs text-neutral-500">Low stock</p>
                <p class="mt-3 text-2xl font-semibold">{{ number_format($lowStockCount) }}</p>
            </article>
            <article class="ds-card p-5">
                <p class="text-xs text-neutral-500">Movements</p>
                <p class="mt-3 text-2xl font-semibold">{{ number_format($recentMovements->count()) }}</p>
            </article>
        </section>

        <section class="mt-5 grid gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(220px,1fr)]">
            <div class="ds-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-black/[0.06] px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold">Low-stock products</h2>
                        <p class="mt-0.5 text-[10px] text-neutral-500">Products at or below threshold</p>
                    </div>
                    <a href="{{ route('reports.low-stock') }}" class="text-xs underline">View all</a>
                </div>
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-black/[0.06] text-neutral-500">
                        <tr><th class="px-5 py-3 font-normal">Product</th><th class="py-3 font-normal">Quantity</th><th class="py-3 font-normal">Threshold</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($lowStockProducts as $product)
                            <tr class="border-b border-black/[0.06] last:border-0">
                                <td class="px-5 py-3">{{ $product->name }}</td><td>{{ $product->current_quantity }}</td><td>{{ $product->low_stock_threshold }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-5 py-8 text-center text-neutral-500">No low-stock products.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <aside class="ds-card p-5">
                <h2 class="text-sm font-semibold">Quick actions</h2>
                <div class="mt-4 space-y-4">
                    <a href="{{ route('purchases.create') }}" class="block text-xs font-medium">Create purchase draft<span class="block mt-1 text-[10px] font-normal text-neutral-500">Prepare a new purchase order.</span></a>
                    <a href="{{ route('stock.create') }}" class="block text-xs font-medium">Record stock movement<span class="block mt-1 text-[10px] font-normal text-neutral-500">Issue or adjust stock.</span></a>
                    <a href="{{ route('reports.movements') }}" class="block text-xs font-medium">View movement history<span class="block mt-1 text-[10px] font-normal text-neutral-500">Review immutable ledger entries.</span></a>
                </div>
            </aside>
        </section>

        <section class="ds-card mt-5 overflow-hidden">
            <div class="flex items-center justify-between border-b border-black/[0.06] px-5 py-4">
                <h2 class="text-sm font-semibold">Recent movements</h2>
                <a href="{{ route('reports.movements') }}" class="text-xs underline">View all</a>
            </div>
            <table class="w-full text-left text-xs">
                <thead class="border-b border-black/[0.06] text-neutral-500"><tr><th class="px-5 py-3 font-normal">Product</th><th class="py-3 font-normal">Type</th><th class="py-3 font-normal">Quantity</th></tr></thead>
                <tbody>
                    @forelse ($recentMovements as $movement)
                        <tr class="border-b border-black/[0.06] last:border-0"><td class="px-5 py-3">{{ $movement->product->name }}</td><td>{{ $movement->type->value }} / {{ $movement->direction->value }}</td><td>{{ $movement->quantity }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-neutral-500">No movements yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>
</x-app-layout>
