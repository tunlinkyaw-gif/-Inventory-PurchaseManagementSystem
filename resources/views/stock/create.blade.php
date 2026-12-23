<x-app-layout>
    <x-slot name="header">Stock movements</x-slot>

    <div class="mx-auto grid max-w-7xl gap-6 p-6 md:grid-cols-3">
        <form method="POST" action="{{ route('stock.issue') }}" class="space-y-3 rounded bg-white p-4 shadow">
            @csrf
            <h2 class="font-semibold">Issue</h2>
            @include('stock.product-field', ['products' => $products])
            <input name="quantity" type="number" min="1" class="block w-full rounded" placeholder="Quantity" required>
            <input name="reason" class="block w-full rounded" placeholder="Reason">
            <button class="rounded bg-red-600 px-3 py-2 text-white">Post issue</button>
        </form>

        @if (auth()->user()->isOwner())
            <form method="POST" action="{{ route('stock.opening') }}" class="space-y-3 rounded bg-white p-4 shadow">
                @csrf
                <h2 class="font-semibold">Opening</h2>
                @include('stock.product-field', ['products' => $products])
                <input name="quantity" type="number" min="1" class="block w-full rounded" placeholder="Quantity" required>
                <button class="rounded bg-indigo-600 px-3 py-2 text-white">Post opening</button>
            </form>
            <form method="POST" action="{{ route('stock.count') }}" class="space-y-3 rounded bg-white p-4 shadow">
                @csrf
                <h2 class="font-semibold">Count adjustment</h2>
                @include('stock.product-field', ['products' => $products])
                <input name="quantity" type="number" min="0" class="block w-full rounded" placeholder="Counted quantity" required>
                <input name="reason" class="block w-full rounded" placeholder="Reason">
                <button class="rounded bg-indigo-600 px-3 py-2 text-white">Post count</button>
            </form>
        @endif
    </div>
</x-app-layout>
