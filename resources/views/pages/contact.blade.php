@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-6 animate-fade-in">
        <div class="grid items-stretch gap-0 overflow-hidden rounded-[2.5rem] bg-sand/60 md:grid-cols-2 border border-border/40 shadow-sm">
            <div class="flex flex-col justify-center px-8 py-14 md:px-14">
                <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase animate-slide-up">Hubungi Saputra Rajoet</div>
                <h1 class="mt-4 font-display text-5xl leading-tight text-foreground md:text-6xl uppercase tracking-tight animate-slide-up">Kami Senang<br />Mendengar Anda</h1>
                <p class="mt-6 max-w-md text-sm leading-relaxed text-muted-foreground animate-slide-up" style="animation-delay: 0.1s">
                    Punya pertanyaan, masukan, atau ingin bekerja sama? Tim kami siap membantu Anda dengan cepat dan ramah melalui berbagai saluran komunikasi.
                </p>
            </div>
            <div class="relative min-h-[400px] overflow-hidden group">
                <img src="{{ asset('images/kontak.png') }}" alt="Contact Us" class="h-full w-full object-cover transition-transform duration-[2000ms] group-hover:scale-105" />
            </div>
        </div>
    </section>

    <!-- Info + Action -->
    <section class="mx-auto max-w-7xl px-6 pt-24 mb-24 animate-fade-in">
        <div class="grid gap-12 lg:grid-cols-2">
            <!-- Form Card -->
            <div class="hover-glow rounded-[2rem] bg-white p-8 md:p-12 ring-1 ring-border/60 shadow-xl shadow-stone-200/50">
                <h2 class="font-display text-3xl uppercase tracking-tight text-foreground">Kirim Pesan</h2>
                <p class="mt-2 text-sm text-muted-foreground font-medium">Lengkapi formulir di bawah, kami akan segera merespon pesan Anda.</p>

                @if(session('success'))
                    <div class="mt-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-sm font-semibold text-emerald-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form class="mt-10 space-y-5" action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="group/input relative">
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" class="w-full rounded-2xl border-border bg-soft/50 py-4 pl-6 pr-4 text-sm placeholder:text-muted-foreground/60 focus:border-primary focus:ring-0 transition-all group-hover/input:border-primary/40 @error('name') border-rose-400 @enderror" />
                        @error('name')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="group/input relative">
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Nomor WhatsApp (contoh: 08123456789)" class="w-full rounded-2xl border-border bg-soft/50 py-4 pl-6 pr-4 text-sm placeholder:text-muted-foreground/60 focus:border-primary focus:ring-0 transition-all group-hover/input:border-primary/40 @error('phone') border-rose-400 @enderror" />
                        @error('phone')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="group/input relative">
                        <textarea rows="4" name="message" placeholder="Pesan Anda..." class="w-full resize-none rounded-2xl border-border bg-soft/50 py-4 pl-6 pr-4 text-sm placeholder:text-muted-foreground/60 focus:border-primary focus:ring-0 transition-all group-hover/input:border-primary/40 @error('message') border-rose-400 @enderror">{{ old('message') }}</textarea>
                        @error('message')
                            <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="hover-lift flex w-full items-center justify-center gap-3 rounded-2xl bg-primary py-5 text-xs font-bold uppercase tracking-widest text-white shadow-lg shadow-primary/20 transition-all hover:bg-primary/90 active:scale-95">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.99 12 19.79 19.79 0 0 1 1.85 3.4 2 2 0 0 1 3.84 1.28h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9a16 16 0 0 0 6.91 6.91l1.08-1.08a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        Hubungi Kami
                    </button>
                </form>
            </div>

            <!-- Contact Details -->
            <div class="flex flex-col justify-between py-4">
                <div class="space-y-10">
                    <div>
                        <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase mb-6">Informasi Kontak</div>
                        <div class="grid gap-6">
                            @foreach([
                                ['icon' => 'MessageCircle', 'label' => 'WhatsApp', 'value' => \App\Models\Setting::get('whatsapp_display', '0812-3456-7890')],
                                ['icon' => 'Mail', 'label' => 'Email', 'value' => \App\Models\Setting::get('contact_email', 'info@saputrarajoet.com')],
                                ['icon' => 'MapPin', 'label' => 'Lokasi', 'value' => \App\Models\Setting::get('contact_address', 'Bandung, Jawa Barat')],
                            ] as $info)
                                <div class="hover-lift flex items-center gap-5 group/item">
                                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cream text-primary ring-1 ring-primary/10 transition-all group-hover/item:bg-primary group-hover/item:text-white">
                                        @if($info['icon'] === 'MessageCircle') <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                                        @elseif($info['icon'] === 'Mail') <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                        @else <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                        @endif
                                    </span>
                                    <div>
                                        <div class="text-[10px] text-muted-foreground uppercase font-bold tracking-widest">{{ $info['label'] }}</div>
                                        <div class="text-base font-bold text-foreground uppercase tracking-tight mt-0.5">{{ $info['value'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <div class="text-[10px] font-bold tracking-[0.3em] text-primary uppercase mb-6">Media Sosial</div>
                        <div class="flex gap-4">
                            @foreach([
                                ['icon' => 'Instagram', 'url' => '#'],
                                ['icon' => 'TikTok', 'url' => \App\Models\Setting::get('tiktok_account_url', '#')],
                                ['icon' => 'Facebook', 'url' => '#'],
                            ] as $social)
                                <a href="{{ $social['url'] }}" target="_blank" class="hover-lift flex h-12 w-12 items-center justify-center rounded-2xl bg-white ring-1 ring-border/60 text-stone-600 hover:text-primary transition-all active:scale-90">
                                    @if($social['icon'] === 'Instagram') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                                    @elseif($social['icon'] === 'TikTok') <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                                    @else <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="mt-12 rounded-[2rem] bg-cream p-8 ring-1 ring-primary/10">
                    <div class="text-[10px] font-bold text-primary uppercase tracking-[0.2em] mb-3">Jam Operasional</div>
                    <div class="text-sm font-bold text-foreground uppercase tracking-tight">Setiap Hari · 08.00 - 20.00 WIB</div>
                    <p class="mt-2 text-xs text-muted-foreground leading-relaxed">Pesan yang masuk di luar jam operasional akan kami balas keesokan harinya.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
