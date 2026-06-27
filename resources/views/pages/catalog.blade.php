@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-6 animate-fade-in">
        <div class="grid items-stretch gap-0 overflow-hidden rounded-[2.5rem] bg-sand/60 md:grid-cols-2 border border-border/40 shadow-sm">
            <div class="flex flex-col justify-center px-8 py-14 md:px-14">
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase animate-slide-up">Koleksi Kami</div>
                <h1 class="mt-4 font-display text-5xl leading-tight text-foreground md:text-6xl uppercase tracking-tight animate-slide-up">Katalog<br />Rajut Premium</h1>
                <p class="mt-6 max-w-md text-sm leading-relaxed text-muted-foreground animate-slide-up" style="animation-delay: 0.1s">
                    Temukan koleksi knitwear pilihan dengan desain modern, kualitas premium, dan kenyamanan setiap hari. Dibuat dengan cinta untuk melengkapi gaya Anda.
                </p>
            </div>
            <div class="relative min-h-[400px] overflow-hidden group">
                <img src="{{ asset('images/katalog.png') }}" alt="Catalog Hero" class="h-full w-full object-cover transition-transform duration-[2000ms] group-hover:scale-105" />
            </div>
        </div>
    </section>

    <!-- Filters -->
    <section class="mx-auto max-w-7xl px-6 pt-12 animate-fade-in" style="animation-delay: 0.2s">
        <form method="GET" action="{{ route('catalog') }}" id="catalog-filter-form">
            <div class="flex flex-wrap items-center gap-6 rounded-3xl bg-white p-5 ring-1 ring-border/50 shadow-sm">
                <div class="flex flex-1 flex-wrap gap-4">
                    <div class="relative min-w-[180px]">
                        <select name="category" onchange="document.getElementById('catalog-filter-form').submit()" class="w-full appearance-none rounded-xl border-border bg-soft/30 px-5 py-3 text-[10px] font-bold uppercase tracking-widest text-foreground hover:border-primary/40 focus:outline-none focus:ring-0 transition-all cursor-pointer">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-stone-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>

                    <div class="relative min-w-[180px]">
                        <select name="sort" onchange="document.getElementById('catalog-filter-form').submit()" class="w-full appearance-none rounded-xl border-border bg-soft/30 px-5 py-3 text-[10px] font-bold uppercase tracking-widest text-foreground hover:border-primary/40 focus:outline-none focus:ring-0 transition-all cursor-pointer">
                            <option value="newest" @selected(request('sort', 'newest') === 'newest')>Terbaru</option>
                            <option value="price-asc" @selected(request('sort') === 'price-asc')>Harga Rendah</option>
                            <option value="price-desc" @selected(request('sort') === 'price-desc')>Harga Tinggi</option>
                        </select>
                        <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-stone-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
                        </div>
                    </div>
                </div>

                @if(request('category') || (request('sort') && request('sort') !== 'newest'))
                    <a href="{{ route('catalog') }}" class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground hover:text-primary transition-colors">
                        Reset Filter
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- Product Grid -->
    <section class="mx-auto max-w-7xl px-6 pt-12 animate-fade-in" style="animation-delay: 0.3s">
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @forelse($products as $product)
                <x-product-card :product="$product" class="hover-lift hover-glow" />
            @empty
                <div class="col-span-full py-24 text-center">
                    <div class="inline-flex h-20 w-20 items-center justify-center rounded-full bg-soft text-primary/40 mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <p class="text-stone-500 font-bold uppercase tracking-widest text-sm">Produk belum tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-16">
            {{ $products->links() }}
        </div>
    </section>

    <!-- Marketplace -->
    <section class="mx-auto max-w-7xl px-6 pt-24 animate-fade-in" style="animation-delay: 0.4s">
        <div class="rounded-[3rem] bg-white p-10 ring-1 ring-border/50 shadow-xl shadow-stone-200/50">
            <div class="grid gap-12 lg:grid-cols-[1.5fr_1fr_1fr] lg:items-center">
                <div>
                    <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase mb-3">Shop With Ease</div>
                    <h3 class="font-display text-3xl text-foreground uppercase tracking-tight">Tersedia di Marketplace</h3>
                    <p class="mt-3 text-sm text-muted-foreground font-medium leading-relaxed">Belanja koleksi Saputra Rajoet dengan aman di platform e-commerce favorit pilihan Anda.</p>
                </div>

                <div class="hover-lift flex flex-col justify-center rounded-3xl bg-soft/50 p-8 border border-border/40 group">
                    <div class="font-display text-2xl font-bold text-[#EE4D2D] uppercase group-hover:scale-110 transition-transform origin-left">Shopee</div>
                    <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mt-1">Saputra Rajoet</p>
                    <a href="{{ \App\Models\Setting::get('shopee_store_url', '#') }}" target="_blank" class="mt-6 block w-full text-center rounded-xl bg-[#EE4D2D] py-3 text-[10px] font-bold uppercase tracking-widest text-white hover:bg-[#EE4D2D]/90 transition-all active:scale-95 shadow-lg shadow-[#EE4D2D]/20">Kunjungi</a>
                </div>

                <div class="hover-lift flex flex-col justify-center rounded-3xl bg-soft/50 p-8 border border-border/40 group">
                    <div class="font-display text-2xl font-bold text-stone-900 uppercase group-hover:scale-110 transition-transform origin-left">TikTok Shop</div>
                    <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest mt-1">Saputra Rajoet</p>
                    <a href="{{ \App\Models\Setting::get('tiktok_shop_url', '#') }}" target="_blank" class="mt-6 block w-full text-center rounded-xl bg-stone-900 py-3 text-[10px] font-bold uppercase tracking-widest text-white hover:bg-stone-800 transition-all active:scale-95 shadow-lg shadow-stone-900/20">Kunjungi</a>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-6 pt-16 mb-24">
        <x-trust-bar />
    </section>
@endsection
