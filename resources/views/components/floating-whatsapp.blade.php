<div x-data="{ expanded: false }"
     @mouseenter="expanded = true"
     @mouseleave="expanded = false"
     class="fixed bottom-6 right-6 z-50 flex items-center transition-all duration-500 ease-in-out">

    <!-- Tooltip/Label -->
    <div x-show="expanded"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-x-4"
         x-transition:enter-end="opacity-100 translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-x-0"
         x-transition:leave-end="opacity-0 -translate-x-4"
         class="mr-3 rounded-2xl bg-white px-5 py-3 shadow-xl ring-1 ring-border/50 border-l-4 border-[#25D366]">
        <div class="text-[10px] font-bold uppercase tracking-widest text-[#25D366]">Butuh Bantuan?</div>
        <div class="text-xs font-bold text-foreground">Hubungi Kami</div>
    </div>

    <!-- Main Button -->
    <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}"
       target="_blank"
       rel="noreferrer"
       class="group relative flex h-14 w-14 items-center justify-center rounded-2xl bg-[#25D366] text-white shadow-xl shadow-green-500/20 transition-all duration-300 hover:scale-110 active:scale-95">
        <!-- Ripple Effect -->
        <span class="absolute inset-0 animate-ping rounded-2xl bg-[#25D366] opacity-20"></span>

        <svg class="relative h-7 w-7 transition-transform duration-500 group-hover:rotate-12" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.55 0 .24 5.3.24 11.82c0 2.08.54 4.12 1.57 5.92L0 24l6.45-1.69a11.8 11.8 0 0 0 5.61 1.43h.01c6.51 0 11.82-5.3 11.82-11.82 0-3.16-1.23-6.13-3.37-8.44ZM12.07 21.7h-.01a9.83 9.83 0 0 1-5.01-1.37l-.36-.22-3.83 1 1.02-3.73-.24-.38a9.82 9.82 0 0 1-1.52-5.18c0-5.43 4.42-9.85 9.86-9.85 2.63 0 5.1 1.02 6.96 2.89a9.78 9.78 0 0 1 2.89 6.96c0 5.43-4.42 9.85-9.86 9.85Zm5.4-7.36c-.29-.14-1.72-.85-1.99-.95-.27-.1-.46-.14-.66.14-.2.29-.76.95-.94 1.15-.17.2-.34.22-.63.07-.29-.14-1.22-.45-2.33-1.45-.86-.77-1.44-1.72-1.61-2.01-.17-.29-.02-.44.12-.58.13-.13.29-.34.43-.51.14-.17.19-.29.29-.48.1-.2.05-.37-.02-.52-.07-.14-.66-1.58-.9-2.16-.24-.57-.49-.49-.66-.49h-.56c-.2 0-.52.07-.8.37s-1.04 1.02-1.04 2.48 1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.08 4.5.71.31 1.27.49 1.71.63.72.23 1.37.2 1.89.12.58-.09 1.72-.7 1.96-1.38.24-.68.24-1.26.17-1.38-.06-.12-.26-.2-.55-.34Z"/>
        </svg>
    </a>
</div>
