@props(['product'])

<div {{ $attributes->merge(['class' => 'group rounded-xl bg-card p-3 ring-1 ring-border/70 transition-shadow hover:shadow-md flex flex-col h-full']) }}>
    <a href="{{ route('product.show', $product->slug) }}" class="relative overflow-hidden rounded-lg bg-cream block"
       @if($product->images && $product->images->count() > 1)
       x-data="{
           images: [
               @foreach($product->images as $img)
                   '{{ asset('storage/' . $img->image_url) }}'{{ ! $loop->last ? ',' : '' }}
               @endforeach
           ],
           activeIndex: 0,
           interval: null,
           start() {
               this.interval = setInterval(() => {
                   this.activeIndex = (this.activeIndex + 1) % this.images.length;
               }, 3000);
           },
           stop() { clearInterval(this.interval); }
       }"
       x-init="start()"
       @mouseenter="stop()"
       @mouseleave="start()"
       @endif>
        
        @if($product->images && $product->images->count() > 1)
            <template x-for="(img, index) in images" :key="index">
                <img
                    x-show="activeIndex === index"
                    x-transition:enter="transition-opacity ease-linear duration-500"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    :src="img"
                    alt="{{ $product->name }}"
                    loading="lazy"
                    class="absolute inset-0 aspect-[4/5] w-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
            </template>
            <!-- Render the first image statically to reserve space and avoid layout shift before Alpine initializes -->
            <img
                src="{{ asset('storage/' . $product->images->first()->image_url) }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="aspect-[4/5] w-full object-cover opacity-0"
            />
            
            <div class="absolute bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white/50 px-2 py-1 backdrop-blur-sm">
                <template x-for="(img, index) in images" :key="'dot-'+index">
                    <div class="h-1.5 rounded-full transition-all duration-300" :class="activeIndex === index ? 'w-4 bg-primary' : 'w-1.5 bg-primary/30'"></div>
                </template>
            </div>
        @else
            <img
                src="{{ isset($product->image) ? asset('images/' . $product->image) : ($product->primary_image ? asset('storage/' . $product->primary_image->image_url) : 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&h=1000&fit=crop') }}"
                alt="{{ $product->name }}"
                loading="lazy"
                class="aspect-[4/5] w-full object-cover transition-transform duration-500 group-hover:scale-105"
            />
        @endif

        @if($product->is_on_sale)
            <div class="absolute left-3 top-3 rounded-md bg-[#7a3038] px-2 py-1 text-[10px] font-bold text-white uppercase tracking-widest z-10">Sale</div>
        @endif
    </a>
    <div class="px-1 pt-4 flex flex-col flex-1">
        <div class="flex-1">
            <h3 class="text-sm font-medium text-foreground group-hover:text-primary transition-colors">
                <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
            </h3>
            <p class="mt-1 text-sm text-primary font-bold">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
        </div>
        <div class="mt-4 grid grid-cols-1 gap-2">
            <a href="{{ route('product.show', $product->slug) }}" class="block rounded-md border border-primary/40 py-2 text-center text-[10px] font-bold uppercase tracking-widest text-primary transition-colors hover:bg-primary hover:text-white">
                Lihat Detail
            </a>
        </div>
    </div>
</div>
