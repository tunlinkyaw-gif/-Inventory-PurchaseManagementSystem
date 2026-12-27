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
        <div class="flex min-h-screen flex-col items-center justify-center px-4">
            <a href="/" class="mb-5 flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-black text-xs font-bold text-white">GS</span>
                <span class="text-base font-semibold">Golden Supply</span>
            </a>
            <div class="w-full max-w-[340px] rounded-lg border border-black/10 bg-white px-5 py-6 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
