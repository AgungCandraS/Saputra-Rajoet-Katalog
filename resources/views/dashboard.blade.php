<x-admin-layout>
    <div class="space-y-8 animate-fade-in">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-[10px] font-bold uppercase tracking-widest text-primary">
                    Administrator
                </div>
                <h1 class="text-3xl md:text-5xl font-display font-bold text-foreground leading-tight tracking-tight">Dashboard Overview</h1>
                <p class="text-sm font-medium text-muted-foreground opacity-60">Ringkasan performa katalog Saputra Rajoet hari ini.</p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Stat 1: Total Products -->
            <div class="bg-card p-6 md:p-8 rounded-[2rem] border border-border shadow-sm group">
                <div class="flex items-center justify-between">
                    <div class="p-3 rounded-xl bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-3xl font-display font-bold text-foreground">{{ $stats['total_products'] }}</h3>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Total Produk</p>
                </div>
            </div>

            <!-- Stat 2: Active Banners -->
            <div class="bg-card p-6 md:p-8 rounded-[2rem] border border-border shadow-sm group">
                <div class="flex items-center justify-between">
                    <div class="p-3 rounded-xl bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-3xl font-display font-bold text-foreground">{{ $stats['hero_slides'] }}</h3>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Slide Carousel</p>
                </div>
            </div>

            <!-- Stat 3: Categories -->
            <div class="bg-card p-6 md:p-8 rounded-[2rem] border border-border shadow-sm group">
                <div class="flex items-center justify-between">
                    <div class="p-3 rounded-xl bg-primary/10 text-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h16"/><path d="M4 16h16"/><path d="M4 12h16"/><path d="M4 8h16"/><path d="M4 4h16"/></svg>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-3xl font-display font-bold text-foreground">{{ $stats['total_categories'] }}</h3>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Kategori</p>
                </div>
            </div>

            <!-- Stat 4: WA Clicks -->
            <div class="bg-card p-6 md:p-8 rounded-[2rem] border border-border shadow-sm group">
                <div class="flex items-center justify-between">
                    <div class="p-3 rounded-xl bg-emerald-100 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </div>
                </div>
                <div class="mt-6">
                    <h3 class="text-3xl font-display font-bold text-foreground">{{ $stats['new_messages'] }}</h3>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-muted-foreground mt-1">Pesan Baru</p>
                </div>
            </div>
        </div>

        <div class="bg-card rounded-[2.5rem] border border-border shadow-sm overflow-hidden">
            <div class="p-6 md:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-border bg-muted/20">
                <div>
                    <h2 class="text-xl font-display font-bold text-foreground">Produk Terbaru</h2>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground opacity-50 mt-1">Catalog Monitoring</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-full bg-primary text-primary-foreground text-[10px] font-bold uppercase tracking-widest">Tambah Produk</a>
                    <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-full border border-border text-[10px] font-bold uppercase tracking-widest text-muted-foreground hover:text-primary">Lihat Semua</a>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[680px]">
                    <thead class="bg-muted/30">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Produk</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Kategori</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Harga</th>
                            <th class="px-6 py-4 text-right text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($latest_products as $product)
                            <tr class="hover:bg-muted/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-10 w-8 rounded-lg bg-muted overflow-hidden border border-border shrink-0">
                                            @if($product->primary_image)
                                                <img src="{{ asset('storage/' . $product->primary_image->image_url) }}" class="h-full w-full object-cover">
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <span class="block text-sm font-bold text-foreground truncate max-w-[220px]">{{ $product->name }}</span>
                                            <span class="block text-[10px] text-muted-foreground font-medium">{{ $product->sku }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><span class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ $product->category->name ?? '-' }}</span></td>
                                <td class="px-6 py-4 text-sm font-bold text-foreground">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="text-primary hover:text-primary/70 transition-colors">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-xs text-muted-foreground font-medium uppercase tracking-widest">Belum ada produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-layout>
