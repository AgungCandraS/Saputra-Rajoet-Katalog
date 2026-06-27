@extends('layouts.app')

@section('content')
<section class="bg-[#fcf8f4] py-16 lg:py-24 animate-fade-in">
    <div class="sr-container">
        <div class="grid lg:grid-cols-[1.02fr_0.98fr] gap-14 lg:gap-20 items-start">
            <div class="space-y-6">
                <nav class="flex text-[10px] font-bold uppercase tracking-[0.2em] text-stone-400 items-center gap-2">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    <a href="{{ route('catalog') }}" class="hover:text-primary transition-colors">Catalog</a>
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    <span class="text-stone-900">{{ $product->category?->name }}</span>
                </nav>

                <div x-data="{
                    images: [
                        @if($product->images->count())
                            @foreach($product->images as $image)
                                '{{ asset('storage/' . $image->image_url) }}'{{ ! $loop->last ? ',' : '' }}
                            @endforeach
                        @else
                            'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=1200&h=1400&fit=crop'
                        @endif
                    ],
                    activeIndex: 0,
                    interval: null,
                    start() {
                        if (this.images.length <= 1) return;
                        this.stop();
                        this.interval = setInterval(() => {
                            this.activeIndex = (this.activeIndex + 1) % this.images.length;
                        }, 4000);
                    },
                    stop() {
                        if (this.interval) clearInterval(this.interval);
                    }
                }" x-init="start()" @mouseenter="stop()" @mouseleave="start()" class="space-y-5">
                    <div class="relative aspect-[4/5] overflow-hidden rounded-[2.6rem] bg-white shadow-[0_28px_60px_rgba(80,50,35,0.12)] border border-stone-100">
                        <template x-for="(image, index) in images" :key="index">
                            <img x-show="activeIndex === index"
                                 x-transition:enter="transition ease-out duration-700"
                                 x-transition:enter-start="opacity-0 scale-105"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 :src="image"
                                 alt="{{ $product->name }}"
                                 class="absolute inset-0 h-full w-full object-cover" />
                        </template>

                        @if($product->images->count() > 1)
                            <div class="absolute bottom-5 left-1/2 flex -translate-x-1/2 items-center gap-2 rounded-full bg-white/80 px-3 py-2 backdrop-blur-sm shadow-lg">
                                <template x-for="(image, index) in images" :key="'dot-' + index">
                                    <button @click="activeIndex = index" class="h-2.5 rounded-full transition-all duration-300" :class="activeIndex === index ? 'w-8 bg-primary' : 'w-2.5 bg-stone-300 hover:bg-primary/40'"></button>
                                </template>
                            </div>
                        @endif
                    </div>

                    @if($product->images->count() > 1)
                        <div class="grid grid-cols-4 sm:grid-cols-5 gap-4">
                            @foreach($product->images as $image)
                                <button @click="activeIndex = {{ $loop->index }}" class="group aspect-square overflow-hidden rounded-2xl border bg-white shadow-sm transition-all duration-300 hover:-translate-y-1" :class="activeIndex === {{ $loop->index }} ? 'border-primary ring-2 ring-primary/20' : 'border-stone-200'">
                                    <img src="{{ asset('storage/' . $image->image_url) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="py-3">
                <div class="rounded-[2.4rem] bg-white/92 p-7 sm:p-9 ring-1 ring-stone-200 shadow-[0_24px_50px_rgba(80,50,35,0.08)] backdrop-blur-sm">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-primary/10 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.25em] text-primary">Koleksi Rajut Premium</span>
                        @if($product->is_featured)
                            <span class="inline-flex items-center rounded-full bg-stone-900 px-4 py-2 text-[10px] font-bold uppercase tracking-[0.25em] text-white">Pilihan Utama</span>
                        @endif
                    </div>

                    <h1 class="mt-6 font-serif text-4xl sm:text-5xl leading-[1.06] text-stone-950">{{ $product->name }}</h1>

                    <div class="mt-6 flex flex-wrap items-end gap-4 border-b border-stone-100 pb-8">
                        <span class="text-3xl sm:text-4xl font-bold text-primary">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                        @if($product->original_price && $product->original_price > $product->price)
                            <div class="pb-1">
                                <div class="text-lg text-stone-400 line-through">Rp {{ number_format((float) $product->original_price, 0, ',', '.') }}</div>
                                <div class="mt-2 inline-flex rounded-full bg-primary/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-primary">Hemat {{ $product->discount_percentage }}%</div>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="rounded-[1.5rem] bg-[#faf4ee] p-4 ring-1 ring-stone-100">
                            <div class="text-[10px] font-bold uppercase tracking-[0.25em] text-stone-400">Material</div>
                            <div class="mt-2 text-sm font-bold uppercase tracking-wide text-stone-900">Premium Soft Knit</div>
                        </div>
                        <div class="rounded-[1.5rem] bg-[#faf4ee] p-4 ring-1 ring-stone-100">
                            <div class="text-[10px] font-bold uppercase tracking-[0.25em] text-stone-400">Kategori</div>
                            <div class="mt-2 text-sm font-bold uppercase tracking-wide text-stone-900">{{ $product->category?->name }}</div>
                        </div>
                    </div>

                    <div class="mt-8 rounded-[2rem] bg-[#fcf8f4] p-6 ring-1 ring-stone-100">
                        <div class="text-[10px] font-bold uppercase tracking-[0.3em] text-primary">Deskripsi Produk</div>
                        <p class="mt-4 text-sm leading-8 text-stone-600">
                            {{ $product->description ?: 'Setiap produk Saputra Rajoet dibuat dengan ketelitian tinggi menggunakan benang rajut berkualitas, nyaman dipakai, dan dirancang untuk melengkapi tampilan yang hangat, modern, serta elegan.' }}
                        </p>
                    </div>

                    <div class="mt-8 space-y-4">
                        <a href="{{ $whatsapp_link }}"
                           target="_blank"
                           class="hover-lift flex w-full items-center justify-center gap-3 rounded-[1.35rem] bg-primary px-6 py-5 text-xs font-bold uppercase tracking-[0.24em] text-white shadow-lg shadow-primary/20 transition-all hover:bg-primary/90 active:scale-[0.99]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                            Hubungi via WhatsApp
                        </a>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <a href="{{ $shopee_url }}" target="_blank" class="hover-lift flex items-center justify-between rounded-[1.4rem] border border-[#EE4D2D]/20 bg-white px-5 py-4 text-[#EE4D2D] shadow-sm transition-all hover:bg-[#EE4D2D] hover:text-white">
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-[0.22em] opacity-80">Kunjungi Toko</div>
                                    <div class="mt-1 font-serif text-xl font-bold">Shopee</div>
                                </div>
                                <span class="font-display text-3xl font-bold">S</span>
                            </a>

                            <a href="{{ $tiktok_shop_url }}" target="_blank" class="hover-lift flex items-center justify-between rounded-[1.4rem] border border-stone-200 bg-white px-5 py-4 text-stone-900 shadow-sm transition-all hover:bg-stone-900 hover:text-white">
                                <div>
                                    <div class="text-[10px] font-bold uppercase tracking-[0.22em] opacity-80">Kunjungi Toko</div>
                                    <div class="mt-1 font-serif text-xl font-bold">TikTok Shop</div>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                            </a>
                        </div>

                        @if($tiktok_account && $tiktok_account !== '#')
                            <a href="{{ $tiktok_account }}" target="_blank" class="inline-flex items-center gap-3 rounded-full bg-[#f5eee7] px-5 py-3 text-[10px] font-bold uppercase tracking-[0.24em] text-stone-600 transition-all hover:bg-stone-900 hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                                Kunjungi Akun TikTok Brand
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($related->count())
    <section class="py-20 bg-white animate-fade-in" style="animation-delay: 0.2s">
        <div class="mx-auto max-w-7xl px-6">
            <div class="mb-12 flex items-end justify-between gap-4">
                <div>
                    <span class="text-primary font-bold tracking-[0.25em] uppercase text-[10px] mb-3 block">You Might Also Like</span>
                    <h2 class="font-display text-3xl text-foreground leading-tight uppercase tracking-tight">Produk Rekomendasi</h2>
                </div>
                <a href="{{ route('catalog') }}" class="text-primary font-bold text-[10px] uppercase tracking-[0.25em] hover:underline">Lihat Semua</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($related as $item)
                    <x-product-card :product="$item" class="hover-lift hover-glow" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
