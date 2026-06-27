<footer class="mt-24 border-t border-border/60 bg-cream/60">
    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 md:grid-cols-3">
        <div>
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Saputra Rajoet" class="h-10 w-10 rounded-md border border-primary/20 object-cover" />
                <div class="leading-tight">
                    <div class="font-display text-lg">Saputra Rajoet</div>
                    <div class="text-[10px] tracking-[0.3em] text-primary">KNITWEAR</div>
                </div>
            </a>
            <p class="mt-4 max-w-xs text-sm text-muted-foreground">
                Fashion rajut modern yang elegan, nyaman, dan berkualitas untuk setiap momen Anda.
            </p>
        </div>
        <div>
            <div class="mb-4 text-xs font-semibold tracking-[0.25em] text-primary">NAVIGASI</div>
            <ul class="space-y-2 text-sm text-muted-foreground">
                <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a></li>
                <li><a href="{{ route('catalog') }}" class="hover:text-primary transition-colors">Catalog</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Hubungi Kami</a></li>
            </ul>
        </div>
        <div>
            <div class="mb-4 text-xs font-semibold tracking-[0.25em] text-primary">IKUTI KAMI</div>
            <div class="flex gap-3">
                @php $instagram_url = \App\Models\Setting::get('instagram_url', '#'); @endphp
                <a href="{{ $instagram_url }}" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-background text-foreground/70 hover:text-primary hover:border-primary/40 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                </a>
                @php $tiktok_account_url = \App\Models\Setting::get('tiktok_account_url', '#'); @endphp
                <a href="{{ $tiktok_account_url }}" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-background text-foreground/70 hover:text-primary hover:border-primary/40 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
                </a>
                @php $shopee_store_url = \App\Models\Setting::get('shopee_store_url', '#'); @endphp
                <a href="{{ $shopee_store_url }}" target="_blank" class="flex h-10 w-10 items-center justify-center rounded-full border border-border bg-background text-foreground/70 hover:text-[#EE4D2D] hover:border-[#EE4D2D]/40 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2v0a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12v0a2 2 0 0 1-2-2V7"/></svg>
                </a>
            </div>
            <div class="mt-6">
                <div class="mb-2 text-xs font-semibold tracking-[0.25em] text-primary">MARKETPLACE</div>
                <div class="space-y-1 text-sm text-muted-foreground">
                    <a href="{{ $shopee_store_url }}" target="_blank" class="flex items-center gap-2 hover:text-[#EE4D2D] transition-colors">
                        <span class="font-bold text-[#EE4D2D]">Shopee</span> — Saputra Rajoet
                    </a>
                    <a href="{{ \App\Models\Setting::get('tiktok_shop_url', '#') }}" target="_blank" class="flex items-center gap-2 hover:text-stone-900 transition-colors">
                        <span class="font-bold text-stone-900">TikTok Shop</span> — Saputra Rajoet
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="border-t border-border/60">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-2 px-6 py-5 text-xs text-muted-foreground md:flex-row">
            <span>© {{ date('Y') }} Saputra Rajoet Knitwear. All rights reserved.</span>
            <span>Dibuat dengan hati di Indonesia ♥</span>
        </div>
    </div>
</footer>
