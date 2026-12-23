<x-app-layout><x-slot name="header">Suppliers</x-slot><div class="mx-auto max-w-7xl p-6">
@can('create', App\Models\Supplier::class)<a href="{{ route('suppliers.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">New supplier</a>@endcan
<div class="mt-6 overflow-x-auto rounded bg-white shadow"><table class="min-w-full"><thead><tr><th class="p-3 text-left">Name</th><th>Phone</th><th>Email</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($suppliers as $supplier)<tr class="border-t"><td class="p-3">{{ $supplier->name }}</td><td>{{ $supplier->phone }}</td><td>{{ $supplier->email }}</td><td>{{ $supplier->is_active ? 'Active' : 'Archived' }}</td><td class="p-3">@can('update',$supplier)<a class="text-indigo-700" href="{{ route('suppliers.edit',$supplier) }}">Edit</a>@endcan</td></tr>@endforeach
</tbody></table></div>{{ $suppliers->links() }}</div></x-app-layout>
