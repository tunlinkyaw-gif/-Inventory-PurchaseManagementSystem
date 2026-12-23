<x-app-layout><x-slot name="header">New category</x-slot><div class="mx-auto max-w-xl p-6"><form method="POST" action="{{ route('categories.store') }}" class="rounded bg-white p-6 shadow">@csrf
<label class="block">Name<input name="name" value="{{ old('name') }}" class="mt-1 w-full rounded border" required></label>
@foreach($errors->all() as $error)<p class="mt-2 text-sm text-red-600">{{ $error }}</p>@endforeach
<button class="mt-4 rounded bg-indigo-600 px-4 py-2 text-white">Create</button></form></div></x-app-layout>
