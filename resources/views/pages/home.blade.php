@extends('layouts.app')

@section('content')
    <!-- Hero Carousel Section -->
    <section class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-6 animate-fade-in">
        <div class="group/carousel grid items-stretch gap-0 overflow-hidden rounded-[2.5rem] bg-sand/60 md:grid-cols-2 border border-border/40 shadow-sm relative">
            <div class="flex flex-col justify-center px-6 py-10 sm:px-8 sm:py-14 md:px-14 md:py-20 relative z-10">
                <div class="text-[11px] font-bold tracking-[0.3em] text-primary uppercase sm:text-xs animate-slide-up">Local Pride, Timeless Knitwear</div>

                <div id="hero-content" class="min-h-[220px]">
                    @forelse($banners as $index => $banner)
                        <div class="banner-text {{ $loop->first ? '' : 'hidden' }}" data-index="{{ $index }}">
                            <h1 class="mt-4 font-display text-4xl leading-[1.05] text-foreground sm:mt-5 sm:text-5xl md:text-6xl uppercase tracking-tight animate-slide-up">
                                {!! $banner->title ?: 'Rajut Modern.<br />Elegan Setiap Hari.' !!}
                            </h1>
                            <p class="mt-5 max-w-md text-sm leading-relaxed text-muted-foreground sm:mt-6 sm:text-base animate-slide-up" style="animation-delay: 0.1s">
                                {{ $banner->description ?: 'Saputra Rajoet Knitwear menghadirkan rajut berkualitas tinggi dengan desain modern, nyaman dipakai, dan dibuat dengan ketelitian oleh pengrajin lokal Indonesia.' }}
                            </p>
                        </div>
                    @empty
                        <div class="banner-text">
                            <h1 class="mt-4 font-display text-4xl leading-[1.05] text-foreground sm:mt-5 sm:text-5xl md:text-6xl uppercase tracking-tight animate-slide-up">
                                {!! \App\Models\Setting::get('home_hero_title', 'Rajut Modern.<br />Elegan Setiap Hari.') !!}
                            </h1>
                            <p class="mt-5 max-w-md text-sm leading-relaxed text-muted-foreground sm:mt-6 sm:text-base animate-slide-up" style="animation-delay: 0.1s">
                                {{ \App\Models\Setting::get('home_hero_subtitle', 'Saputra Rajoet Knitwear menghadirkan rajut berkualitas tinggi dengan desain modern, nyaman dipakai, dan dibuat dengan ketelitian oleh pengrajin lokal Indonesia.') }}
                            </p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-7 sm:mt-8">
                    <a href="{{ route('catalog') }}" class="hover-lift inline-flex items-center gap-2 rounded-xl bg-primary px-6 py-4 text-xs font-bold text-white shadow-lg shadow-primary/20 transition-all hover:bg-primary/90 uppercase tracking-widest">
                        Lihat Katalog <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 ml-1"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                @if($banners->count() > 1)
                <div class="mt-10 flex items-center gap-3">
                    @foreach($banners as $index => $banner)
                    <button type="button" data-slide="{{ $index }}" class="hero-dot group/dot relative h-2 transition-all duration-300 {{ $loop->first ? 'w-10' : 'w-2' }}" aria-label="Go to slide {{ $index + 1 }}">
                        <span class="absolute inset-0 rounded-full {{ $loop->first ? 'bg-primary' : 'bg-foreground/20 group-hover/dot:bg-primary/40' }} transition-colors"></span>
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="relative min-h-[340px] sm:min-h-[420px] md:min-h-0 overflow-hidden">
                <div id="hero-carousel" class="splide h-full" aria-label="Hero Carousel">
                    <div class="splide__track h-full">
                        <ul class="splide__list h-full">
                            @forelse($banners as $banner)
                            <li class="splide__slide h-full">
                                @php
                                    if (str_starts_with($banner->image_url, 'http')) {
                                        $bannerSrc = $banner->image_url;
                                    } elseif (str_starts_with($banner->image_url, 'storage/') || str_starts_with($banner->image_url, 'images/')) {
                                        $bannerSrc = asset($banner->image_url);
                                    } else {
                                        $bannerSrc = asset('images/' . $banner->image_url);
                                    }
                                @endphp
                                <img src="{{ $bannerSrc }}" alt="{{ $banner->title }}" class="h-full w-full object-cover transition-transform duration-[2000ms] group-hover/carousel:scale-105" width="1280" height="1280" />
                            </li>
                            @empty
                            <li class="splide__slide h-full">
                                <img src="{{ asset('images/hero-model.jpg') }}" alt="Default Hero" class="h-full w-full object-cover" width="1280" height="1280" />
                            </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Splide Initialization -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const root = document.getElementById('hero-carousel');
            const dots = Array.from(document.querySelectorAll('.hero-dot'));
            const texts = Array.from(document.querySelectorAll('.banner-text'));

            if (!root) return;

            const splide = new Splide(root, {
                type: 'fade',
                rewind: true,
                autoplay: true,
                interval: 5000,
                pauseOnHover: false,
                pauseOnFocus: false,
                arrows: false,
                pagination: false,
                speed: 1000,
            });

            const updateActiveState = function (index) {
                dots.forEach((dot, i) => {
                    if (i === index) {
                        dot.classList.remove('w-2');
                        dot.classList.add('w-10');
                        dot.querySelector('span').classList.remove('bg-foreground/20');
                        dot.querySelector('span').classList.add('bg-primary');
                    } else {
                        dot.classList.remove('w-10');
                        dot.classList.add('w-2');
                        dot.querySelector('span').classList.remove('bg-primary');
                        dot.querySelector('span').classList.add('bg-foreground/20');
                    }
                });

                texts.forEach((text, i) => {
                    if (i === index) {
                        text.classList.remove('hidden');
                        text.classList.add('animate-slide-up');
                    } else {
                        text.classList.add('hidden');
                        text.classList.remove('animate-slide-up');
                    }
                });
            };

            splide.on('mounted move', function () {
                updateActiveState(splide.index);
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', function () {
                    splide.go(index);
                });
            });

            splide.mount();
        });
    </script>

    <!-- Featured Products -->
    <section class="mx-auto max-w-7xl px-6 pt-24 animate-fade-in" style="animation-delay: 0.2s">
        <div class="mb-10 flex items-end justify-between">
            <div>
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Produk Pilihan</div>
                <h2 class="mt-3 font-display text-4xl text-foreground uppercase tracking-tight">Rajut Favorit Pekan Ini</h2>
            </div>
            <a href="{{ route('catalog') }}" class="hover-lift hidden text-[10px] font-bold uppercase tracking-widest text-primary hover:underline md:block transition-all">Lihat semua produk →</a>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($featured as $product)
                <x-product-card :product="$product" class="hover-lift hover-glow" />
            @endforeach
        </div>
    </section>

    <!-- About Teaser -->
    <section class="mx-auto max-w-7xl px-6 pt-24 animate-fade-in" style="animation-delay: 0.4s">
        <div class="group grid items-center gap-12 rounded-[3rem] bg-cream p-6 ring-1 ring-border/60 md:grid-cols-2 md:p-12 overflow-hidden">
            <div class="relative overflow-hidden rounded-[2rem] shadow-2xl">
                <img src="{{ asset('images/about-stack.jpg') }}" alt="Knit sweaters" width="1024" height="1024" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-105" />
            </div>
            <div>
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Tentang Kami</div>
                <h2 class="mt-4 font-display text-4xl text-foreground uppercase leading-[1.1] tracking-tight">Kualitas Rajut,<br />Dibuat dengan Hati</h2>
                <p class="mt-6 text-sm leading-relaxed text-muted-foreground">
                    {{ \App\Models\Setting::get('about_teaser', 'Kami berkomitmen menghadirkan rajut dengan kualitas terbaik, desain yang timeless, dan kenyamanan yang terasa di setiap helai. Setiap produk dibuat dengan detail dan ketelitian oleh pengrajin lokal berpengalaman.') }}
                </p>
                <a href="{{ route('about') }}" class="hover-lift mt-8 inline-flex items-center gap-3 text-[10px] font-bold uppercase tracking-widest text-primary group/link transition-all">
                    Pelajari cerita kami
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-white transition-transform group-hover/link:translate-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Marketplace -->
    <section class="mx-auto max-w-7xl px-6 pt-24 pb-12 animate-fade-in" style="animation-delay: 0.6s">
        <div class="text-center mb-12">
            <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Marketplace Resmi</div>
            <h2 class="mt-3 font-display text-3xl text-foreground uppercase tracking-tight">Tersedia di Platform Favorit</h2>
        </div>
        <div class="grid gap-6 md:grid-cols-2 max-w-4xl mx-auto">
            <div class="hover-lift hover-glow flex items-center justify-between rounded-2xl bg-white p-8 ring-1 ring-border/60 shadow-sm border border-transparent hover:border-primary/10">
                <div class="flex items-center gap-5">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EE4D2D]/10 text-[#EE4D2D] font-display text-2xl font-bold">S</div>
                    <div>
                        <div class="font-display text-xl font-bold uppercase text-[#EE4D2D]">Shopee</div>
                        <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">{{ \App\Models\Setting::get('shopee_handle', 'Saputra Rajoet') }}</p>
                    </div>
                </div>
                <a href="{{ \App\Models\Setting::get('shopee_store_url', '#') }}" target="_blank" class="rounded-xl border-2 border-[#EE4D2D]/20 px-6 py-2.5 text-[10px] font-bold uppercase tracking-widest text-[#EE4D2D] hover:bg-[#EE4D2D] hover:text-white transition-all active:scale-95">Kunjungi</a>
            </div>

            <div class="hover-lift hover-glow flex items-center justify-between rounded-2xl bg-white p-8 ring-1 ring-border/60 shadow-sm border border-transparent hover:border-primary/10">
                <div class="flex items-center gap-5">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-stone-900/5 text-stone-900">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                    </div>
                    <div>
                        <div class="font-display text-xl font-bold uppercase text-stone-900">TikTok Shop</div>
                        <p class="text-[10px] font-bold text-muted-foreground uppercase tracking-widest">{{ \App\Models\Setting::get('tiktok_handle', 'Saputra Rajoet') }}</p>
                    </div>
                </div>
                <a href="{{ \App\Models\Setting::get('tiktok_shop_url', '#') }}" target="_blank" class="rounded-xl border-2 border-stone-200 px-6 py-2.5 text-[10px] font-bold uppercase tracking-widest text-stone-900 hover:bg-stone-900 hover:text-white transition-all active:scale-95">Kunjungi</a>
            </div>
        </div>
    </section>

    <!-- Trust bar -->
    <section class="mx-auto max-w-7xl px-6 pt-10">
        <x-trust-bar />
    </section>

    <!-- Contact bar -->
    <section class="mx-auto max-w-7xl px-6 pt-16 mb-24 animate-fade-in" style="animation-delay: 0.8s">
        <div class="rounded-[3rem] bg-stone-900 p-8 md:p-16 text-white shadow-2xl relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 h-80 w-80 rounded-full bg-primary/20 blur-[120px]"></div>
            <div class="absolute -left-20 -top-20 h-60 w-60 rounded-full bg-primary/10 blur-[100px]"></div>

            <div class="grid gap-12 md:grid-cols-4 md:items-center relative z-10">
                <div class="md:col-span-1 border-b md:border-b-0 md:border-r border-white/10 pb-8 md:pb-0 md:pr-12">
                    <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Butuh Bantuan?</div>
                    <div class="mt-4 font-display text-3xl font-bold uppercase leading-tight tracking-tight">Kami Siap Membantu Anda</div>
                </div>

                <div class="md:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-10">
                    <div class="flex items-center gap-5 group/item cursor-pointer">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 text-primary ring-1 ring-white/10 transition-all group-hover/item:bg-primary group-hover/item:text-white group-hover/item:shadow-lg group-hover/item:shadow-primary/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                        </span>
                        <div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest font-bold">WhatsApp</div>
                            <div class="text-base font-bold uppercase tracking-tight mt-1">{{ \App\Models\Setting::get('whatsapp_display', '0812-3456-7890') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-5 group/item cursor-pointer">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 text-primary ring-1 ring-white/10 transition-all group-hover/item:bg-primary group-hover/item:text-white group-hover/item:shadow-lg group-hover/item:shadow-primary/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        </span>
                        <div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest font-bold">Email</div>
                            <div class="text-base font-bold lowercase tracking-tight mt-1">{{ \App\Models\Setting::get('contact_email', 'info@saputrarajoet.com') }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-5 group/item cursor-pointer">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/5 text-primary ring-1 ring-white/10 transition-all group-hover/item:bg-primary group-hover/item:text-white group-hover/item:shadow-lg group-hover/item:shadow-primary/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        </span>
                        <div>
                            <div class="text-[10px] text-white/40 uppercase tracking-widest font-bold">Lokasi</div>
                            <div class="text-base font-bold uppercase tracking-tight mt-1">{{ \App\Models\Setting::get('contact_address', 'Bandung, Jawa Barat') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
