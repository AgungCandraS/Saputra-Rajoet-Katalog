<x-admin-layout>
    @section('title', 'Banner Carousel')

    <div class="space-y-10 animate-fade-in">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">
                Banner Manager
            </div>
            <h1 class="text-4xl font-display font-bold text-foreground leading-[0.9] tracking-tighter">Banner Carousel</h1>
            <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground mt-3 opacity-60">Kelola foto dan teks carousel hero di halaman beranda.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-[1.5rem] text-sm font-medium animate-fade-in">
                {{ session('success') }}
            </div>
        @endif

        {{-- Upload Foto Baru --}}
        <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border">
            <div class="p-10">
                <h2 class="text-xl font-display font-bold text-foreground tracking-tight mb-6">Tambah Foto Carousel</h2>
                <form action="{{ route('admin.content.banner.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    <div class="grid gap-6 md:grid-cols-2">
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">Foto Slide *</label>
                            <input type="file" name="image" accept="image/*" required
                                   class="block w-full text-sm text-foreground file:mr-4 file:py-3 file:px-6 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:uppercase file:tracking-widest file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer" />
                            <p class="text-[10px] text-muted-foreground opacity-60">Format: JPG, PNG, WebP. Maks 3MB. Rekomendasi ukuran 1280x960px.</p>
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">Judul Slide (opsional)</label>
                            <input type="text" name="title" placeholder="Judul slide ini..."
                                   class="block w-full rounded-full border-border bg-background/30 px-6 py-4 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-4 focus:ring-primary/5" />
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">Deskripsi Slide (opsional)</label>
                            <input type="text" name="description" placeholder="Deskripsi singkat..."
                                   class="block w-full rounded-full border-border bg-background/30 px-6 py-4 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-4 focus:ring-primary/5" />
                        </div>
                        <div class="space-y-3">
                            <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">Urutan Tampil</label>
                            <input type="number" name="sort_order" placeholder="1, 2, 3..." min="1"
                                   class="block w-full rounded-full border-border bg-background/30 px-6 py-4 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-4 focus:ring-primary/5" />
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-3 rounded-full bg-primary px-10 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-primary-foreground shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all active:scale-[0.98]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            Tambah Foto
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Daftar Foto Carousel --}}
        <div class="space-y-4">
            <h2 class="text-[10px] font-bold uppercase tracking-[0.3em] text-muted-foreground px-1">Foto Carousel Saat Ini ({{ $banners->count() }} slide)</h2>
            @forelse($banners as $banner)
                <div class="bg-card rounded-[2rem] overflow-hidden shadow-sm border border-border flex flex-col sm:flex-row">
                    <div class="sm:w-56 relative aspect-[16/9] sm:aspect-auto overflow-hidden shrink-0">
                        @php
                            if (str_starts_with($banner->image_url, 'http')) {
                                $adminBannerSrc = $banner->image_url;
                            } elseif (str_starts_with($banner->image_url, 'storage/') || str_starts_with($banner->image_url, 'images/')) {
                                $adminBannerSrc = asset($banner->image_url);
                            } else {
                                $adminBannerSrc = asset('images/' . $banner->image_url);
                            }
                        @endphp
                        <img src="{{ $adminBannerSrc }}"
                             alt="{{ $banner->title }}"
                             class="h-full w-full object-cover" />
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full bg-black/50 backdrop-blur-sm text-[10px] font-bold text-white">#{{ $banner->sort_order }}</span>
                        </div>
                    </div>
                    <div class="flex-1 p-8 flex flex-col justify-between gap-4">
                        <div>
                            <div class="font-bold text-foreground text-lg">{{ $banner->title ?: 'Slide tanpa judul' }}</div>
                            @if($banner->description)
                                <p class="text-sm text-muted-foreground mt-1">{{ $banner->description }}</p>
                            @endif
                        </div>
                        <div class="flex justify-end">
                            <form action="{{ route('admin.content.banner.destroy', $banner) }}" method="POST" onsubmit="return confirm('Hapus foto slide ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl border border-rose-100 text-rose-500 text-[10px] font-bold uppercase tracking-widest hover:bg-rose-50 hover:border-rose-300 transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                    Hapus Slide
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-card rounded-[2rem] py-20 text-center border border-border border-dashed">
                    <p class="text-muted-foreground/40 font-bold uppercase tracking-[0.3em] text-xs">Belum ada foto carousel. Tambahkan di atas.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-admin-layout>
