<x-admin-layout>
    @section('title', 'Manajemen Konten Halaman')

    <div class="max-w-4xl space-y-10 animate-fade-in">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">
                Content Manager
            </div>
            <h1 class="text-4xl font-display font-bold text-foreground leading-[0.9] tracking-tighter">Page Content</h1>
            <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground mt-3 opacity-60">Ubah isi teks dan informasi pada halaman Beranda dan Tentang Kami.</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 px-6 py-4 rounded-2xl text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div x-data="{ tab: 'home' }" class="space-y-8">
            <div class="flex gap-2 p-1 bg-muted/30 rounded-2xl w-fit border border-border">
                <button @click="tab = 'home'" :class="tab === 'home' ? 'bg-background shadow-sm text-primary' : 'text-muted-foreground hover:text-foreground'" class="px-6 py-2.5 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">Tab Beranda</button>
                <button @click="tab = 'about'" :class="tab === 'about' ? 'bg-background shadow-sm text-primary' : 'text-muted-foreground hover:text-foreground'" class="px-6 py-2.5 rounded-xl text-[10px] font-bold uppercase tracking-widest transition-all">Tab Tentang Kami</button>
            </div>

            <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border">
                <div class="p-12">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf

                        <div x-show="tab === 'home'" class="space-y-10">
                            @foreach($settings['content_home'] ?? [] as $setting)
                                <div class="space-y-4">
                                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                        {{ str_replace('HOME HERO ', '', str_replace('_', ' ', strtoupper($setting->key))) }}
                                    </label>
                                    @if($setting->type === 'text')
                                        <textarea name="{{ $setting->key }}" rows="4" class="w-full rounded-[2rem] border-border bg-background/30 px-8 py-5 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5">{{ $setting->value }}</textarea>
                                    @else
                                        <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div x-show="tab === 'about'" class="space-y-10">
                            @foreach($settings['content_about'] ?? [] as $setting)
                                <div class="space-y-4">
                                    <label class="block text-[10px] font-bold uppercase tracking-[0.2em] text-muted-foreground/60">
                                        {{ str_replace('ABOUT ', '', str_replace('_', ' ', strtoupper($setting->key))) }}
                                    </label>
                                    @if($setting->type === 'text')
                                        <textarea name="{{ $setting->key }}" rows="8" class="w-full rounded-[2rem] border-border bg-background/30 px-8 py-5 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5">{{ $setting->value }}</textarea>
                                    @else
                                        <input type="text" name="{{ $setting->key }}" value="{{ $setting->value }}" class="block w-full rounded-full border-border bg-background/30 px-8 py-5 text-sm font-medium text-foreground transition-all focus:border-primary focus:ring-8 focus:ring-primary/5" />
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-12 pt-12 border-t border-background flex justify-end">
                            <button type="submit" class="inline-flex items-center justify-center gap-3 rounded-full bg-primary px-12 py-5 text-[10px] font-bold uppercase tracking-[0.25em] text-primary-foreground shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
