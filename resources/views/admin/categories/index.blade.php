<x-admin-layout>
    @section('title', 'Kategori')

    <div class="space-y-8 animate-fade-in">
        <div class="flex items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">Kategori Produk</div>
                <h1 class="font-display text-4xl font-bold tracking-tighter text-foreground">Manajemen Kategori</h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground/60">Atur kelompok produk untuk filter katalog publik.</p>
            </div>
            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-primary-foreground shadow-lg shadow-primary/20 transition-all hover:-translate-y-0.5 hover:bg-primary/90">Tambah Kategori</a>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded-2xl border border-rose-100 bg-rose-50 px-6 py-4 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
        @endif

        <div class="overflow-hidden rounded-[3rem] border border-border bg-card shadow-sm">
            <table class="w-full text-left">
                <thead class="border-b border-background bg-muted/30">
                    <tr>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Nama</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Produk</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Status</th>
                        <th class="px-10 py-6 text-right text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-background">
                    @forelse($categories as $category)
                        <tr class="transition-colors hover:bg-background/30">
                            <td class="px-10 py-6">
                                <div class="font-bold text-foreground">{{ $category->name }}</div>
                                <div class="mt-1 text-[10px] font-bold uppercase tracking-widest text-muted-foreground/50">/{{ $category->slug }}</div>
                            </td>
                            <td class="px-10 py-6 text-sm font-bold text-muted-foreground">{{ $category->products_count }}</td>
                            <td class="px-10 py-6">
                                <span class="rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-widest {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-muted/30 text-muted-foreground border border-border' }}">{{ $category->is_active ? 'Aktif' : 'Draft' }}</span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-xl border border-border px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-muted-foreground hover:text-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl border border-rose-100 px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-10 py-16 text-center text-sm text-muted-foreground">Belum ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $categories->links() }}
    </div>
</x-admin-layout>
