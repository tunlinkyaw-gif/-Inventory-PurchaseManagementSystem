<x-app-layout>
    <x-slot name="header">Categories</x-slot>
    <div class="mx-auto max-w-7xl p-6">
        @can('create', App\Models\Category::class)<a href="{{ route('categories.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-white">New category</a>@endcan
        <div class="mt-6 overflow-x-auto rounded bg-white shadow">
            <table class="min-w-full"><thead><tr><th class="p-3 text-left">Name</th><th>Products</th><th>Status</th><th></th></tr></thead><tbody>
            @foreach($categories as $category)<tr class="border-t">
                <td class="p-3">{{ $category->name }}</td><td>{{ $category->products_count }}</td><td>{{ $category->is_active ? 'Active' : 'Archived' }}</td>
                <td class="p-3">@can('update', $category)<a class="text-indigo-700" href="{{ route('categories.edit', $category) }}">Edit</a>@endcan</td>
            </tr>@endforeach
            </tbody></table>
        </div>{{ $categories->links() }}
    </div>
</x-app-layout>
