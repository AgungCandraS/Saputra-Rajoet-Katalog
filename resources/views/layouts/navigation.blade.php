<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-border/60 bg-background/85 backdrop-blur-md">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-4 sm:px-6">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 group">
            <img src="{{ asset('images/logo.png') }}" alt="Saputra Rajoet" class="h-10 w-10 shrink-0 rounded-md border border-primary/20 bg-cream object-cover sm:h-11 sm:w-11 transition-transform group-hover:scale-105" />
            <div class="min-w-0 leading-tight">
                <div class="truncate font-display text-lg text-stone-900 sm:text-xl">Saputra Rajoet</div>
                <div class="text-[9px] tracking-[0.3em] text-primary sm:text-[10px] font-bold">KNITWEAR</div>
            </div>
        </a>

        <div class="hidden items-center gap-10 md:flex">
            <a href="{{ route('catalog') }}" class="text-sm {{ request()->routeIs('catalog') ? 'text-primary font-medium border-b border-primary pb-1' : 'text-foreground/80 hover:text-primary transition-colors' }}">Catalog</a>
            <a href="{{ route('about') }}" class="text-sm {{ request()->routeIs('about') ? 'text-primary font-medium border-b border-primary pb-1' : 'text-foreground/80 hover:text-primary transition-colors' }}">About</a>
            <a href="{{ route('contact') }}" class="text-sm {{ request()->routeIs('contact') ? 'text-primary font-medium border-b border-primary pb-1' : 'text-foreground/80 hover:text-primary transition-colors' }}">Contact</a>
        </div>

        <div class="flex items-center gap-3 sm:gap-5">
            <button type="button" @click="open = !open" aria-label="Open menu" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-border bg-card text-foreground/70 md:hidden">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><line x1="3" x2="21" y1="6" y2="6"/><line x1="3" x2="21" y1="12" y2="12"/><line x1="3" x2="21" y1="18" y2="18"/></svg>
                <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition class="border-t border-border/60 bg-background md:hidden">
        <div class="mx-auto flex max-w-7xl flex-col px-4 py-4 sm:px-6">
            <a href="{{ route('catalog') }}" class="py-3 text-sm {{ request()->routeIs('catalog') ? 'text-primary font-medium' : 'text-foreground/80' }}">Catalog</a>
            <a href="{{ route('about') }}" class="py-3 text-sm {{ request()->routeIs('about') ? 'text-primary font-medium' : 'text-foreground/80' }}">About</a>
            <a href="{{ route('contact') }}" class="py-3 text-sm {{ request()->routeIs('contact') ? 'text-primary font-medium' : 'text-foreground/80' }}">Contact</a>
        </div>
    </div>
</nav>
