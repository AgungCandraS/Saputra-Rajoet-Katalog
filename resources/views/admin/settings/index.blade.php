<x-admin-layout>
    <div class="max-w-4xl space-y-10 animate-fade-in">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">
                Configuration
            </div>
            <h1 class="text-4xl font-display font-bold text-foreground leading-[0.9] tracking-tighter">Pengaturan Umum</h1>
            <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground mt-3 opacity-60">Kelola identitas brand, kontak resmi, media sosial, marketplace, dan SEO.</p>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border border-green-100 text-green-800 px-6 py-4 rounded-[1.5rem] text-sm font-medium animate-fade-in">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf

            {{-- ===== KONTAK & WHATSAPP ===== --}}
            <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border mb-8">
                <div class="p-10 space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-[10px] font-display font-bold uppercase tracking-[0.3em] text-primary shrink-0">Kontak & WhatsApp</h3>
                        <div class="h-[1px] flex-1 bg-background"></div>
                    </div>

                    @php
                        $contactKeys = ['whatsapp_number', 'whatsapp_display', 'contact_email', 'contact_address', 'operating_hours'];
                        $contactLabels = [
                            'whatsapp_number' => 'Nomor WhatsApp (format internasional)',
                            'whatsapp_display' => 'Tampilan Nomor WA (untuk display di website)',
                            'contact_email' => 'Email Resmi',
                            'contact_address' => 'Lokasi / Kota',
                            'operating_hours' => 'Jam Operasional',
                        ];
                        $contactHelp = [
                            'whatsapp_number' => 'Format: 6281234567890 (diawali kode negara 62, tanpa + atau spasi)',
                            'whatsapp_display' => 'Contoh: 0812-3456-7890 (yang tampil di website)',
                            'contact_email' => 'Email yang ditampilkan di halaman Kontak',
                            'contact_address' => 'Contoh: Bandung, Jawa Barat',
                            'operating_hours' => 'Contoh: Senin–Sabtu, 08.00–20.00 WIB',
                        ];
                    @endphp

                    @foreach($contactKeys as $key)
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                {{ $contactLabels[$key] ?? str_replace('_', ' ', strtoupper($key)) }}
                            </label>
                            <div class="relative group">
                                <input type="text" name="{{ $key }}" value="{{ \App\Models\Setting::get($key) }}"
                                       class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                            </div>
                            @if(isset($contactHelp[$key]))
                                <p class="text-[10px] text-muted-foreground italic opacity-60">{{ $contactHelp[$key] }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ===== MEDIA SOSIAL ===== --}}
            <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border mb-8">
                <div class="p-10 space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-[10px] font-display font-bold uppercase tracking-[0.3em] text-primary shrink-0">Media Sosial</h3>
                        <div class="h-[1px] flex-1 bg-background"></div>
                    </div>

                    @php
                        $socialKeys = ['instagram_url', 'facebook_url', 'instagram_handle'];
                        $socialLabels = [
                            'instagram_url'    => 'URL Instagram (link lengkap)',
                            'instagram_handle' => 'Handle Instagram (contoh: @saputrarajoet)',
                            'facebook_url'     => 'URL Facebook (link lengkap)',
                        ];
                    @endphp

                    @foreach($socialKeys as $key)
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                {{ $socialLabels[$key] ?? str_replace('_', ' ', strtoupper($key)) }}
                            </label>
                            <input type="text" name="{{ $key }}" value="{{ \App\Models\Setting::get($key) }}"
                                   class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ===== MARKETPLACE ===== --}}
            <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border mb-8">
                <div class="p-10 space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-[10px] font-display font-bold uppercase tracking-[0.3em] text-primary shrink-0">Marketplace</h3>
                        <div class="h-[1px] flex-1 bg-background"></div>
                    </div>

                    @php
                        $marketplaceKeys = ['shopee_handle', 'shopee_store_url', 'tiktok_handle', 'tiktok_shop_url', 'tiktok_account_url'];
                        $marketplaceLabels = [
                            'shopee_handle'      => 'Nama Toko Shopee',
                            'shopee_store_url'   => 'URL Toko Shopee (link lengkap)',
                            'tiktok_handle'      => 'Nama Toko TikTok Shop',
                            'tiktok_shop_url'    => 'URL Toko TikTok Shop (link lengkap)',
                            'tiktok_account_url' => 'URL Akun TikTok Brand (link video konten)',
                        ];
                    @endphp

                    @foreach($marketplaceKeys as $key)
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                {{ $marketplaceLabels[$key] ?? str_replace('_', ' ', strtoupper($key)) }}
                            </label>
                            <input type="text" name="{{ $key }}" value="{{ \App\Models\Setting::get($key) }}"
                                   class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ===== SEO ===== --}}
            <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border mb-8">
                <div class="p-10 space-y-8">
                    <div class="flex items-center gap-6">
                        <h3 class="text-[10px] font-display font-bold uppercase tracking-[0.3em] text-primary shrink-0">SEO & Identitas Website</h3>
                        <div class="h-[1px] flex-1 bg-background"></div>
                    </div>

                    @php
                        $seoKeys = ['site_title', 'meta_description', 'meta_keywords', 'favicon_url'];
                        $seoLabels = [
                            'site_title'       => 'Judul Website (Title Tag)',
                            'meta_description' => 'Meta Deskripsi (maks 160 karakter)',
                            'meta_keywords'    => 'Meta Keywords (pisahkan dengan koma)',
                            'favicon_url'      => 'URL Favicon',
                        ];
                    @endphp

                    @foreach($seoKeys as $key)
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                {{ $seoLabels[$key] ?? str_replace('_', ' ', strtoupper($key)) }}
                            </label>
                            @if(in_array($key, ['meta_description', 'meta_keywords']))
                                <textarea name="{{ $key }}" rows="3"
                                          class="w-full rounded-[2rem] border-border bg-background/30 px-8 py-5 text-sm font-medium tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5">{{ \App\Models\Setting::get($key) }}</textarea>
                            @else
                                <input type="text" name="{{ $key }}" value="{{ \App\Models\Setting::get($key) }}"
                                       class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium tracking-wide text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end pb-10">
                <button type="submit" class="inline-flex items-center justify-center gap-3 rounded-full bg-primary px-14 py-5 text-[10px] font-bold uppercase tracking-[0.25em] text-primary-foreground transition-all hover:bg-primary/90 active:scale-[0.98] shadow-lg shadow-primary/20 group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Simpan Semua Pengaturan
                </button>
            </div>
        </form>

        <div class="text-center pb-10">
            <p class="text-[10px] font-bold uppercase tracking-[0.4em] text-muted-foreground opacity-30">Saputra Rajoet &bull; Control Panel</p>
        </div>
    </div>
</x-admin-layout>
