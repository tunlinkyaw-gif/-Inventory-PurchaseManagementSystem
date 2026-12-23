<x-app-layout><x-slot name="header">New product</x-slot><div class="mx-auto max-w-xl p-6"><form method="POST" action="{{ route('products.store') }}" class="rounded bg-white p-6 shadow">@csrf
<label class="block">Category<select name="category_id" class="mt-1 w-full rounded border">@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
@foreach(['sku'=>'SKU','name'=>'Name','unit'=>'Unit','low_stock_threshold'=>'Low-stock threshold'] as $field=>$label)<label class="mt-3 block">{{ $label }}<input name="{{ $field }}" value="{{ old($field) }}" type="{{ $field === 'low_stock_threshold' ? 'number' : 'text' }}" class="mt-1 w-full rounded border"></label>@endforeach
@foreach($errors->all() as $error)<p class="mt-2 text-sm text-red-600">{{ $error }}</p>@endforeach
<button class="mt-4 rounded bg-indigo-600 px-4 py-2 text-white">Create</button></form></div></x-app-layout>
