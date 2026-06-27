<x-admin-layout>
    @section('title', 'Edit Produk')

    <div class="max-w-4xl space-y-8 animate-fade-in">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.products.index') }}" class="p-2 rounded-xl hover:bg-secondary text-muted-foreground transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <h1 class="text-3xl font-display font-bold text-foreground">Edit Produk</h1>
        </div>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-8">
            @csrf
            @method('PUT')
            <div class="md:col-span-8 space-y-6">
                <div class="bg-card p-8 rounded-[2rem] border border-border shadow-sm space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Deskripsi</label>
                        <textarea name="description" rows="6" class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>

                <div class="bg-card p-8 rounded-[2rem] border border-border shadow-sm space-y-6">
                    <h3 class="text-sm font-display font-bold text-foreground">Gallery Produk</h3>
                    @if($product->images->count())
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($product->images as $image)
                                <div class="aspect-[3/4] rounded-2xl overflow-hidden border border-border bg-muted">
                                    <img src="{{ asset('storage/' . $image->image_url) }}" class="h-full w-full object-cover">
                                </div>
                            @endforeach
                        </div>
                    @endif
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Tambah Foto Baru</label>
                        <input type="file" name="images[]" multiple class="block w-full text-sm text-muted-foreground file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-[10px] file:font-bold file:uppercase file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition-all cursor-pointer">
                    </div>
                </div>
            </div>

            <div class="md:col-span-4 space-y-6">
                <div class="bg-card p-8 rounded-[2rem] border border-border shadow-sm space-y-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Kategori</label>
                        <select name="product_category_id" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-bold uppercase tracking-widest focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all outline-none">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('product_category_id', $product->product_category_id) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Harga (Rp)</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-bold focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl bg-muted/10 border border-border">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="w-5 h-5 rounded-lg border-border text-primary focus:ring-primary/20">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-foreground">Publish Produk</span>
                    </div>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-3 rounded-full bg-primary px-8 py-5 text-[10px] font-bold uppercase tracking-widest text-primary-foreground shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all active:scale-95">Update Produk</button>
                </div>
            </div>
        </form>
    </div>
</x-admin-layout>
