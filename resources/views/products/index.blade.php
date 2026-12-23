<x-app-layout><x-slot name="header">Products</x-slot><div class="mx-auto max-w-7xl p-6">
@can('create', App\Models\Product::class)<a href="{{ route('products.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">New product</a>@endcan
<div class="mt-6 overflow-x-auto rounded bg-white shadow"><table class="min-w-full"><thead><tr><th class="p-3 text-left">SKU</th><th>Name</th><th>Category</th><th>Stock</th><th>Unit</th><th></th></tr></thead><tbody>
@foreach($products as $product)<tr class="border-t"><td class="p-3">{{ $product->sku }}</td><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td>{{ $product->current_quantity }}</td><td>{{ $product->unit }}</td><td class="p-3">@can('update',$product)<a class="text-indigo-700" href="{{ route('products.edit',$product) }}">Edit</a>@endcan</td></tr>@endforeach
</tbody></table></div>{{ $products->links() }}</div></x-app-layout>
