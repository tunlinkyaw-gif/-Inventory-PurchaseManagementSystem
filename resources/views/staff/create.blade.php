<x-app-layout><x-slot name="header">New staff account</x-slot><div class="mx-auto max-w-xl p-6"><form method="POST" action="{{ route('staff.store') }}" class="rounded bg-white p-6 shadow">@csrf
@foreach(['name'=>'Name','email'=>'Email','password'=>'Password','password_confirmation'=>'Confirm password'] as $field=>$label)<label class="mt-3 block">{{ $label }}<input name="{{ $field }}" type="{{ str_contains($field,'password') ? 'password' : 'text' }}" class="mt-1 w-full rounded border" required></label>@endforeach
@foreach($errors->all() as $error)<p class="mt-2 text-sm text-red-600">{{ $error }}</p>@endforeach
<button class="mt-4 rounded bg-indigo-600 px-4 py-2 text-white">Create account</button></form></div></x-app-layout>
