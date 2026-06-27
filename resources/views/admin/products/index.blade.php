<x-admin-layout>
    @section('title', 'Manajemen Produk')

    <div class="space-y-8 animate-fade-in">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-[10px] font-bold uppercase tracking-widest text-primary">
                    Katalog Produk
                </div>
                <h1 class="text-3xl md:text-4xl font-display font-bold text-foreground tracking-tight">Manajemen Produk</h1>
                <p class="text-sm text-muted-foreground/70">Kelola produk rajut, status publish, harga, dan foto katalog.</p>
            </div>

            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-3 px-6 py-3 rounded-full bg-primary text-primary-foreground text-[10px] font-bold uppercase tracking-widest shadow-lg shadow-primary/20 transition-all hover:bg-primary/90 active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="bg-card p-4 md:p-6 rounded-[2rem] border border-border shadow-sm flex flex-col md:flex-row gap-4 md:items-center">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-muted-foreground/40">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </div>
                <input type="text" placeholder="Cari produk..." class="block w-full rounded-2xl border-border bg-background/60 py-3 pl-12 pr-4 text-sm font-medium focus:border-primary focus:ring-4 focus:ring-primary/5">
            </div>
        </div>

        <div class="bg-card rounded-[2rem] border border-border shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left min-w-[760px]">
                    <thead class="bg-muted/30 border-b border-border">
                        <tr>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Produk</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Kategori</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground">Harga</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground text-center">Pilihan</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground text-center">Status</th>
                            <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-muted-foreground text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($products as $product)
                            <tr class="hover:bg-muted/10 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-4">
                                        <div class="h-14 w-12 rounded-xl bg-muted/20 border border-border overflow-hidden shrink-0">
                                            @if($product->primary_image)
                                                <img src="{{ asset('storage/' . $product->primary_image->image_url) }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="h-full w-full flex items-center justify-center text-muted-foreground/30">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-sm font-bold text-foreground truncate max-w-[220px]">{{ $product->name }}</p>
                                            <p class="text-[10px] font-medium text-muted-foreground uppercase tracking-widest">{{ $product->sku }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4"><span class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground">{{ $product->category->name ?? 'Uncategorized' }}</span></td>
                                <td class="px-6 py-4"><div class="text-sm font-bold text-foreground">Rp {{ number_format($product->price, 0, ',', '.') }}</div></td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST">
                                        @csrf
                                        <button type="submit" title="{{ $product->is_featured ? 'Hapus dari Pilihan' : 'Jadikan Produk Pilihan' }}"
                                            class="p-2 rounded-xl border transition-all {{ $product->is_featured ? 'border-amber-300 bg-amber-50 text-amber-500 hover:bg-amber-100' : 'border-border text-muted-foreground/30 hover:border-amber-300 hover:text-amber-400' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="{{ $product->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest {{ $product->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-muted/30 text-muted-foreground border border-border' }}">
                                        {{ $product->is_active ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="p-2 rounded-xl border border-border text-muted-foreground hover:text-primary hover:bg-primary/5 transition-all" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl border border-border text-muted-foreground hover:text-rose-600 hover:bg-rose-50 transition-all" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center text-sm text-muted-foreground">Belum ada produk terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($products->hasPages())
                <div class="p-6 border-t border-border bg-muted/10">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</x-admin-layout>
