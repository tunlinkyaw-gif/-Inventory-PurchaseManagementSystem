<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#efefef] font-sans text-black antialiased">
        @include('layouts.navigation')

        <main class="min-h-screen pl-[196px] pt-[49px]">
            @if (session('status'))
                <div class="mx-auto max-w-[1180px] px-8 pt-5">
                    <p class="rounded-md border border-black/20 bg-white px-4 py-3 text-sm">{{ session('status') }}</p>
                </div>
            @endif

            {{ $slot }}
        </main>
    </body>
</html>
