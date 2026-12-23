<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <section class="grid gap-4 sm:grid-cols-3">
                <article class="rounded-lg bg-white p-6 shadow">
                    <p class="text-sm text-gray-500">Active products</p>
                    <p class="mt-2 text-3xl font-semibold">{{ $productCount }}</p>
                </article>
                <article class="rounded-lg bg-white p-6 shadow">
                    <p class="text-sm text-gray-500">Low stock</p>
                    <p class="mt-2 text-3xl font-semibold">{{ $lowStockCount }}</p>
                    <a href="{{ route('reports.low-stock') }}" class="mt-3 inline-block text-sm text-indigo-600">View report</a>
                </article>
                <article class="rounded-lg bg-white p-6 shadow">
                    <p class="text-sm text-gray-500">Open drafts</p>
                    <p class="mt-2 text-3xl font-semibold">{{ $draftCount }}</p>
                    <a href="{{ route('purchases.index', ['status' => 'draft']) }}" class="mt-3 inline-block text-sm text-indigo-600">View purchases</a>
                </article>
            </section>

            <section class="grid gap-6 lg:grid-cols-2">
                <div class="rounded-lg bg-white shadow overflow-hidden">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <h3 class="font-semibold">Low-stock products</h3>
                        <a class="text-sm text-indigo-600" href="{{ route('reports.low-stock') }}">All</a>
                    </div>
                    <table class="min-w-full">
                        <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Product</th>
                                <th class="px-6 py-3">Qty</th>
                                <th class="px-6 py-3">Threshold</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lowStockProducts as $product)
                                <tr class="border-t">
                                    <td class="px-6 py-3">{{ $product->name }}</td>
                                    <td class="px-6 py-3">{{ $product->current_quantity }}</td>
                                    <td class="px-6 py-3">{{ $product->low_stock_threshold }}</td>
                                </tr>
                            @empty
                                <tr><td class="px-6 py-4 text-sm text-gray-500" colspan="3">No low-stock products.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="rounded-lg bg-white shadow overflow-hidden">
                    <div class="flex items-center justify-between border-b px-6 py-4">
                        <h3 class="font-semibold">Recent movements</h3>
                        <a class="text-sm text-indigo-600" href="{{ route('reports.movements') }}">All</a>
                    </div>
                    <table class="min-w-full">
                        <thead class="bg-gray-50 text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Product</th>
                                <th class="px-6 py-3">Type</th>
                                <th class="px-6 py-3">Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentMovements as $movement)
                                <tr class="border-t">
                                    <td class="px-6 py-3">{{ $movement->product->name }}</td>
                                    <td class="px-6 py-3">{{ $movement->type->value }} / {{ $movement->direction->value }}</td>
                                    <td class="px-6 py-3">{{ $movement->quantity }}</td>
                                </tr>
                            @empty
                                <tr><td class="px-6 py-4 text-sm text-gray-500" colspan="3">No movements yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
