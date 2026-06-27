<div x-show="sidebarOpen"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-black/50 z-40 lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       class="w-[280px] bg-secondary border-r border-border flex flex-col fixed inset-y-0 left-0 z-50 transition-transform duration-300 lg:translate-x-0">
    <div class="p-8 pb-6 flex items-center justify-between">
        <a href="{{ route('home') }}" class="block group">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 flex items-center justify-center rounded-xl bg-primary text-primary-foreground shadow-lg shadow-primary/20 transition-transform group-hover:scale-105">
                    <span class="font-display text-xl font-bold italic">S</span>
                </div>
                <div>
                    <div class="font-display text-lg font-bold tracking-tight text-foreground leading-none">Saputra Rajoet</div>
                    <div class="text-[10px] font-bold uppercase tracking-widest text-primary mt-1">Knitwear</div>
                </div>
            </div>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden p-2 rounded-xl hover:bg-primary/10 text-muted-foreground transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
    </div>

    <div class="px-3 py-4 flex-1 overflow-y-auto">
        <div class="text-[11px] font-bold uppercase tracking-widest text-primary/60 px-5 mb-5 opacity-70">Main Menu</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Dashboard</span>
            </a>

            <a href="{{ route('admin.products.index') }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.products.*') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Katalog Produk</span>
            </a>

            <a href="{{ Route::has('admin.categories.index') ? route('admin.categories.index') : '#' }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="M4 20h16"/><path d="M4 16h16"/><path d="M4 12h16"/><path d="M4 8h16"/><path d="M4 4h16"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Kategori</span>
            </a>

            <a href="{{ route('admin.content.index') }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.content.*') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Banner Carousel</span>
            </a>
        </nav>

        <div class="text-[11px] font-bold uppercase tracking-widest text-primary/60 px-5 mt-10 mb-5 opacity-70">Engagement</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.inquiries.index') }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.inquiries.*') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="M22 17a2 2 0 0 1-2 2H4l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Pesan Masuk</span>
                @php
                    $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="ml-auto flex h-5 w-5 items-center justify-center rounded-full bg-primary text-[9px] font-bold text-white">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @endif
            </a>
        </nav>

        <div class="text-[11px] font-bold uppercase tracking-widest text-primary/60 px-5 mt-10 mb-5 opacity-70">Configuration</div>
        <nav class="space-y-1">
            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.settings.index') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.1a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Pengaturan</span>
            </a>

            <a href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}"
               class="flex items-center gap-3.5 px-5 py-3 rounded-2xl transition-all active:scale-[0.98] group {{ request()->routeIs('admin.users.*') ? 'bg-primary text-primary-foreground shadow-lg shadow-primary/20' : 'text-muted-foreground hover:bg-primary/10 hover:text-primary' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:scale-110"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span class="text-xs font-bold uppercase tracking-widest">Manajemen User</span>
            </a>
        </nav>
    </div>

    <div class="p-6 mt-auto">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex w-full items-center justify-center gap-3 py-3 rounded-2xl bg-muted/50 border border-border text-xs font-bold uppercase tracking-widest text-muted-foreground hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-all group">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="group-hover:-translate-x-0.5 transition-transform"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>
