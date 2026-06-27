<x-admin-layout>
    @section('title', 'Tambah User')

    <div class="max-w-2xl space-y-8 animate-fade-in">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.users.index') }}" class="p-2 rounded-xl hover:bg-secondary text-muted-foreground transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <h1 class="text-3xl font-display font-bold text-foreground">Tambah User Admin</h1>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="bg-card p-8 rounded-[2rem] border border-border shadow-sm space-y-6">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
            </div>
            <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Password</label>
                    <input type="password" name="password" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required class="block w-full rounded-2xl border-border bg-muted/20 px-6 py-4 text-sm font-medium focus:border-primary focus:ring-8 focus:ring-primary/5 transition-all">
                </div>
            </div>
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-muted/10 border border-border">
                <input type="checkbox" name="is_admin" value="1" checked class="w-5 h-5 rounded-lg border-border text-primary focus:ring-primary/20">
                <span class="text-[11px] font-bold uppercase tracking-widest text-foreground">Admin Access</span>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-3 rounded-full bg-primary px-10 py-5 text-[10px] font-bold uppercase tracking-widest text-primary-foreground shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all active:scale-95">Simpan User</button>
        </form>
    </div>
</x-admin-layout>
