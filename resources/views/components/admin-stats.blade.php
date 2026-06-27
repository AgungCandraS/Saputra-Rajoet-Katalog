@props(['label', 'value', 'icon', 'color' => 'primary'])

<div class="bg-white rounded-[2rem] p-8 shadow-[0_10px_40px_rgba(0,0,0,0.03)] border border-stone-100 hover-lift group">
    <div class="flex items-center justify-between">
        <div class="space-y-2">
            <p class="text-[10px] font-extrabold uppercase tracking-[0.2em] text-stone-400">{{ $label }}</p>
            <h3 class="text-4xl font-serif text-stone-900">{{ $value }}</h3>
        </div>
        <div class="p-4 bg-{{ $color }}/5 text-{{ $color }} rounded-2xl group-hover:scale-110 transition-transform">
            {!! $icon !!}
        </div>
    </div>
</div>
