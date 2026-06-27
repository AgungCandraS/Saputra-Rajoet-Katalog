@php
    $trustItems = [
        [
            'title' => 'Belanja Aman',
            'desc' => 'Transaksi aman & terpercaya di marketplace resmi Shopee dan TikTok Shop.',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/></svg>'
        ],
        [
            'title' => 'Order via WhatsApp',
            'desc' => 'Mudah & cepat melalui WhatsApp Official kami. Respon ramah & cepat.',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>'
        ],
        [
            'title' => 'Kualitas Premium',
            'desc' => 'Setiap produk dibuat dari benang rajut pilihan berkualitas tinggi dan tahan lama.',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.734H5.81a1 1 0 0 1-.957-.734L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294z"/></svg>'
        ],
        [
            'title' => 'Pengrajin Lokal',
            'desc' => 'Dibuat oleh pengrajin lokal berpengalaman di Bandung, Jawa Barat.',
            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>'
        ],
    ];
@endphp

<div class="rounded-xl bg-card p-6 ring-1 ring-border/70">
    <div class="grid gap-6 md:grid-cols-4">
        @foreach($trustItems as $item)
            <div class="flex items-start gap-3">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-cream text-primary ring-1 ring-primary/20">
                    {!! $item['icon'] !!}
                </span>
                <div>
                    <div class="text-sm font-semibold text-foreground">{{ $item['title'] }}</div>
                    <p class="mt-0.5 text-xs leading-relaxed text-muted-foreground">{{ $item['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>
