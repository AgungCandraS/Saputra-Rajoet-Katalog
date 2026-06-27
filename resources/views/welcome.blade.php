@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-6 pt-6">
        <div class="grid items-stretch gap-0 overflow-hidden rounded-2xl bg-sand/60 md:grid-cols-2">
            <div class="flex flex-col justify-center px-8 py-14 md:px-14 md:py-20">
                <div class="text-xs font-semibold tracking-[0.3em] text-primary">LOCAL PRIDE, TIMELESS KNITWEAR</div>
                <h1 class="mt-5 font-display text-5xl leading-[1.05] text-foreground md:text-6xl">
                    Rajut Modern.<br />Elegan Setiap Hari.
                </h1>
                <p class="mt-6 max-w-md text-base leading-relaxed text-muted-foreground">
                    Saputra Rajoet Knitwear menghadirkan rajut berkualitas tinggi dengan desain modern, nyaman dipakai, dan dibuat dengan ketelitian oleh pengrajin lokal Indonesia.
                </p>
                <div class="mt-8">
                    <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 rounded-md bg-primary px-6 py-3.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-primary/90">
                        Lihat Katalog
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
                <div class="mt-10 flex items-center gap-2">
                    <span class="h-1.5 w-6 rounded-full bg-primary"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-foreground/30"></span>
                    <span class="h-1.5 w-1.5 rounded-full bg-foreground/30"></span>
                </div>
            </div>
            <div class="relative">
                <img src="{{ asset('images/hero-model.jpg') }}" alt="Model wearing knitwear cardigan" class="h-full w-full object-cover" width="1280" height="1280" />
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="mx-auto max-w-7xl px-6 pt-20">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <div class="text-xs font-semibold tracking-[0.3em] text-primary">PRODUK PILIHAN</div>
                <h2 class="mt-3 font-display text-4xl text-foreground">Pilihan Rajut Favorit untuk Anda</h2>
            </div>
            <a href="{{ route('catalog') }}" class="hidden text-sm text-primary hover:underline md:block">Lihat semua produk →</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $featuredProducts = [
                    ['slug' => 'cardigan-knit-oversize', 'name' => 'Cardigan Knit Oversize', 'price' => 249000, 'image' => 'product-cardigan-beige.jpg'],
                    ['slug' => 'sweater-knit-standar', 'name' => 'Sweater Knit Standar', 'price' => 219000, 'image' => 'product-sweater-brown.jpg'],
                    ['slug' => 'v-neck-knit-vest', 'name' => 'V-Neck Knit Vest', 'price' => 199000, 'image' => 'product-vest-beige.jpg'],
                    ['slug' => 'knit-top-stripe', 'name' => 'Knit Top Stripe', 'price' => 179000, 'image' => 'product-stripe.jpg'],
                ];
            @endphp
            @foreach($featuredProducts as $p)
                <x-product-card :product="(object)$p" />
            @endforeach
        </div>
    </section>

    <!-- About Teaser -->
    <section class="mx-auto max-w-7xl px-6 pt-20">
        <div class="grid items-center gap-10 rounded-2xl bg-cream p-6 ring-1 ring-border/60 md:grid-cols-2 md:p-10">
            <img src="{{ asset('images/about-stack.jpg') }}" alt="Folded knit sweaters with brand tag" width="1024" height="1024" loading="lazy" class="aspect-[4/3] w-full rounded-xl object-cover" />
            <div>
                <div class="text-xs font-semibold tracking-[0.3em] text-primary">TENTANG KAMI</div>
                <h2 class="mt-3 font-display text-4xl text-foreground">Kualitas Rajut,<br />Dibuat dengan Hati</h2>
                <p class="mt-5 text-sm leading-relaxed text-muted-foreground">
                    Kami berkomitmen menghadirkan rajut dengan kualitas terbaik, desain yang timeless, dan kenyamanan yang terasa di setiap helai. Setiap produk dibuat dengan detail dan ketelitian oleh pengrajin lokal berpengalaman.
                </p>
                <a href="{{ route('about') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-primary hover:underline">
                    Pelajari cerita kami <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Marketplace -->
    <section class="mx-auto max-w-7xl px-6 pt-16">
        <div class="grid gap-6 md:grid-cols-3 md:items-center">
            <div>
                <div class="text-xs font-semibold tracking-[0.3em] text-primary">BELANJA AMAN & TERPERCAYA</div>
                <h2 class="mt-3 font-display text-3xl text-foreground">Temukan Kami di Marketplace Resmi</h2>
            </div>
            @foreach([
                ['name' => 'Shopee', 'handle' => 'Saputra Rajoet Knitwear', 'color' => 'text-[#EE4D2D]'],
                ['name' => 'TikTok Shop', 'handle' => 'Saputra Rajoet Knitwear', 'color' => 'text-foreground'],
            ] as $m)
                <div class="rounded-xl bg-card p-6 ring-1 ring-border/70">
                    <div class="font-display text-xl {{ $m['color'] }}">{{ $m['name'] }}</div>
                    <p class="mt-1 text-sm text-muted-foreground">{{ $m['handle'] }}</p>
                    <button class="mt-4 w-full rounded-md border border-primary/40 py-2 text-sm font-medium text-primary hover:bg-primary hover:text-white transition-colors">Kunjungi Toko</button>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Trust bar -->
    <section class="mx-auto max-w-7xl px-6 pt-10">
        <x-trust-bar />
    </section>

    <!-- Contact bar -->
    <section class="mx-auto max-w-7xl px-6 pt-10 mb-20">
        <div class="rounded-xl bg-card p-6 ring-1 ring-border/70">
            <div class="grid gap-6 md:grid-cols-4 md:items-center">
                <div>
                    <div class="text-xs font-semibold tracking-[0.3em] text-primary">BUTUH BANTUAN?</div>
                    <div class="mt-2 font-display text-xl">Kami Siap Membantu Anda</div>
                </div>
                @foreach([
                    ['icon' => 'MessageCircle', 'label' => 'WhatsApp', 'value' => '0812-3456-7890'],
                    ['icon' => 'Mail', 'label' => 'Email', 'value' => 'info@saputrarajoet.com'],
                    ['icon' => 'MapPin', 'label' => 'Lokasi', 'value' => 'Bandung, Jawa Barat'],
                ] as $c)
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-10 w-10 items-center justify-center rounded-full bg-cream text-primary ring-1 ring-primary/20">
                            @if($c['icon'] === 'MessageCircle') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                            @elseif($c['icon'] === 'Mail') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            @else <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            @endif
                        </span>
                        <div>
                            <div class="text-xs text-muted-foreground uppercase">{{ $c['label'] }}</div>
                            <div class="text-sm font-medium">{{ $c['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
