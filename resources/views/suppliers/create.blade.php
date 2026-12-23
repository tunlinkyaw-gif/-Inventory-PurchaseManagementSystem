<x-app-layout><x-slot name="header">New supplier</x-slot><div class="mx-auto max-w-xl p-6"><form method="POST" action="{{ route('suppliers.store') }}" class="rounded bg-white p-6 shadow">@csrf
@foreach(['name'=>'Name','phone'=>'Phone','email'=>'Email','address'=>'Address'] as $field=>$label)<label class="mt-3 block">{{ $label }}<input name="{{ $field }}" value="{{ old($field) }}" class="mt-1 w-full rounded border"></label>@endforeach
@foreach($errors->all() as $error)<p class="mt-2 text-sm text-red-600">{{ $error }}</p>@endforeach
<button class="mt-4 rounded bg-indigo-600 px-4 py-2 text-white">Create</button></form></div></x-app-layout>
