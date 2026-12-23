<x-app-layout>
    <x-slot name="header">New purchase draft</x-slot>

    <form method="POST" action="{{ route('purchases.store') }}" class="mx-auto max-w-4xl space-y-4 p-6">
        @csrf
        <label class="block">Reference<input name="reference" class="block w-full rounded" required value="{{ old('reference', 'PO-'.now()->format('Y').'-'.str_pad((string) random_int(1,9999), 4, '0', STR_PAD_LEFT)) }}"></label>
        <label class="block">Supplier<select name="supplier_id" class="block w-full rounded">@foreach ($suppliers as $supplier)<option value="{{ $supplier->id }}">{{ $supplier->name }}</option>@endforeach</select></label>
        <label class="block">Order date<input type="date" name="order_date" class="block rounded" max="{{ today()->toDateString() }}" value="{{ today()->toDateString() }}" required></label>

        <div class="space-y-3">
            @for ($i = 0; $i < 3; $i++)
                <div class="grid grid-cols-3 gap-3">
                    <select name="items[{{ $i }}][product_id]" class="rounded"><option value="">Product</option>@foreach ($products as $product)<option value="{{ $product->id }}">{{ $product->name }}</option>@endforeach</select>
                    <input name="items[{{ $i }}][quantity]" type="number" min="1" class="rounded" placeholder="Quantity">
                    <input name="items[{{ $i }}][unit_cost]" type="number" min="1" class="rounded" placeholder="Unit cost MMK">
                </div>
            @endfor
        </div>
        <button class="rounded bg-indigo-600 px-4 py-2 text-white">Create draft</button>
    </form>
</x-app-layout>
