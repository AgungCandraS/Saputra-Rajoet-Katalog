<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Saputra Rajoet') }} - Admin Access</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[#F8F7F2] font-sans antialiased text-[#3D3A38]">
        <div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 lg:p-8">
            <div class="w-full max-w-5xl">
                {{ $slot }}
            </div>

            <div class="mt-12 text-center">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#7A6A61]/60">
                    &copy; {{ date('Y') }} Saputra Rajoet Knitwear. All Rights Reserved.
                </p>
            </div>
        </div>
    </body>
</html>
