@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-6 animate-fade-in">
        <div class="grid items-stretch gap-0 overflow-hidden rounded-[2.5rem] bg-sand/60 md:grid-cols-2 border border-border/40 shadow-sm">
            <div class="flex flex-col justify-center px-8 py-14 md:px-14">
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase animate-slide-up">Tentang Kami</div>
                <h1 class="mt-4 font-display text-5xl leading-tight text-foreground md:text-6xl uppercase tracking-tight animate-slide-up">Tentang<br />Saputra Rajoet</h1>
                <p class="mt-6 max-w-md text-sm leading-relaxed text-muted-foreground animate-slide-up" style="animation-delay: 0.1s">
                    Saputra Rajoet hadir dari kecintaan kami pada rajut yang nyaman, timeless, dan berkualitas. Setiap helai dibuat dengan ketelitian, menghadirkan kehangatan dan keanggunan dalam setiap hari Anda.
                </p>
            </div>
            <div class="relative min-h-[400px] overflow-hidden group">
                <img src="{{ asset('images/tentang.png') }}" alt="Tentang Saputra Rajoet" class="h-full w-full object-cover transition-transform duration-[2000ms] group-hover:scale-105" />
            </div>
        </div>
    </section>

    <!-- Story + Values -->
    <section class="mx-auto max-w-7xl px-6 pt-24 animate-fade-in">
        <div class="grid gap-16 md:grid-cols-2 items-center">
            <div class="order-2 md:order-1">
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Cerita Brand Kami</div>
                <h2 class="mt-4 font-display text-4xl text-foreground uppercase leading-tight tracking-tight">Dibuat dengan Hati,<br />Untuk Setiap Momen</h2>
                <p class="mt-6 text-sm leading-relaxed text-muted-foreground">
                    Saputra Rajoet berkomitmen menghadirkan produk rajut dengan kualitas terbaik, desain modern yang timeless, dan kenyamanan dalam setiap helai.
                </p>
                <p class="mt-4 text-sm leading-relaxed text-muted-foreground">
                    Setiap produk dibuat dengan detail dan ketelitian oleh pengrajin lokal berpengalaman, menjadikan setiap rajut bukan hanya pakaian, tetapi juga cerita dan kebanggaan.
                </p>
            </div>
            <div class="order-1 md:order-2 grid grid-cols-2 gap-4">
                @php
                    $values = [
                        ['icon' => 'Award', 'title' => 'Kualitas Premium', 'desc' => 'Benang pilihan, halus, dan tahan lama.'],
                        ['icon' => 'Sparkles', 'title' => 'Desain Modern', 'desc' => 'Model kekinian yang elegan.'],
                        ['icon' => 'Heart', 'title' => 'Nyaman Dipakai', 'desc' => 'Lembut dan sejuk di kulit.'],
                        ['icon' => 'MapPin', 'title' => 'Local Pride', 'desc' => 'Dibuat di Bandung, Indonesia.'],
                    ];
                @endphp
                @foreach($values as $v)
                    <div class="hover-lift rounded-2xl bg-white p-6 shadow-sm ring-1 ring-border/50 text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-cream text-primary mb-4 transition-colors group-hover:bg-primary group-hover:text-white">
                            @if($v['icon'] === 'Award') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                            @elseif($v['icon'] === 'Sparkles') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 1.912 5.813a2 2 0 0 0 1.275 1.275L21 12l-5.813 1.912a2 2 0 0 0-1.275 1.275L12 21l-1.912-5.813a2 2 0 0 0-1.275-1.275L3 12l5.813-1.912a2 2 0 0 0 1.275-1.275L12 3Z"/></svg>
                            @elseif($v['icon'] === 'Heart') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
                            @else <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            @endif
                        </span>
                        <div class="text-[10px] font-bold text-foreground uppercase tracking-widest">{{ $v['title'] }}</div>
                        <p class="mt-2 text-[9px] leading-relaxed text-muted-foreground font-bold uppercase tracking-tighter">{{ $v['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="mx-auto max-w-7xl px-6 pt-24 animate-fade-in">
        <div class="text-center mb-12">
            <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Proses Kami</div>
            <h2 class="mt-4 font-display text-4xl text-foreground uppercase tracking-tight">Dari Benang Menjadi Karya</h2>
        </div>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $steps = [
                    ['n' => '01', 'title' => 'Pemilihan Bahan', 'desc' => 'Benang premium yang halus dan sejuk.'],
                    ['n' => '02', 'title' => 'Perajutan Presisi', 'desc' => 'Dikerjakan dengan mesin modern & teliti.'],
                    ['n' => '03', 'title' => 'Finishing Manual', 'desc' => 'Pengecekan detail jahitan satu per satu.'],
                    ['n' => '04', 'title' => 'Siap Digunakan', 'desc' => 'Dikemas rapi menuju lemari Anda.'],
                ];
            @endphp
            @foreach($steps as $s)
                <div class="hover-lift group rounded-[2rem] bg-cream/40 p-8 border border-border/40 transition-all hover:bg-white hover:shadow-xl hover:shadow-primary/5">
                    <div class="text-4xl font-display text-primary/20 transition-colors group-hover:text-primary/40 font-bold mb-6">{{ $s['n'] }}</div>
                    <div class="text-sm font-bold text-foreground uppercase tracking-widest mb-3">{{ $s['title'] }}</div>
                    <p class="text-xs leading-relaxed text-muted-foreground font-medium">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Bandung Pride -->
    <section class="mx-auto max-w-7xl px-6 pt-24 mb-24 animate-fade-in">
        <div class="grid items-center gap-12 md:grid-cols-2">
            <div class="relative group overflow-hidden rounded-[2.5rem] shadow-2xl">
                <img src="{{ asset('images/bandung.jpg') }}" alt="Bandung" class="aspect-[4/3] w-full object-cover transition-transform duration-[2000ms] group-hover:scale-105" />
                <div class="absolute inset-0 bg-primary/10 mix-blend-multiply group-hover:bg-transparent transition-all"></div>
            </div>
            <div>
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase">Bandung Pride</div>
                <h2 class="mt-4 font-display text-4xl text-foreground uppercase leading-tight tracking-tight">Brand Rajut Lokal Asli Bandung</h2>
                <p class="mt-6 text-sm leading-relaxed text-muted-foreground">
                    Kami bangga menjadi bagian dari industri kreatif Indonesia. Setiap produk Saputra Rajoet dibuat di Bandung oleh pengrajin lokal berpengalaman, mendukung ekonomi lokal dan melestarikan seni merajut.
                </p>
                <div class="mt-10 grid grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <div class="text-[10px] font-bold text-primary uppercase tracking-widest">100% Produk Lokal</div>
                        <div class="h-1 w-12 bg-primary/20 rounded-full"></div>
                    </div>
                    <div class="flex flex-col gap-2">
                        <div class="text-[10px] font-bold text-primary uppercase tracking-widest">Standar Ekspor</div>
                        <div class="h-1 w-12 bg-primary/20 rounded-full"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
