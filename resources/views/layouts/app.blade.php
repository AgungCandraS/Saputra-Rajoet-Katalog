<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Saputra Rajoet') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Splide CMS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/js/splide.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-soft font-sans antialiased text-stone-950 selection:bg-primary selection:text-white"
    x-data="{ isLoading: false }"
    @livewire-loading.window="isLoading = true"
    @livewire-load.window="isLoading = false"
    @alpine-loading.window="isLoading = true"
    @alpine-load.window="isLoading = false">
    <!-- Loading Strip -->
    <div x-show="isLoading"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 w-0"
         x-transition:enter-end="opacity-100 w-full"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-0 left-0 z-[9999] h-1 bg-primary shadow-[0_0_10px_rgba(139,30,36,0.5)]"
         style="display: none;"></div>

    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white/80 backdrop-blur-sm">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main class="flex-1">
            @yield('content')
            {{ $slot ?? '' }}
        </main>

        <x-public-footer />
        <x-floating-whatsapp />
    </div>
</body>
</html>
