<x-admin-layout>
    @section('title', 'Manajemen User')

    <div class="space-y-8 animate-fade-in">
        <div class="flex items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">Administrator</div>
                <h1 class="font-display text-4xl font-bold tracking-tighter text-foreground">Daftar Pengguna</h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground/60">Kelola akses admin dan user ke sistem CMS.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center rounded-full bg-primary px-8 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-primary-foreground shadow-lg shadow-primary/20 transition-all hover:-translate-y-0.5 hover:bg-primary/90">Tambah User</a>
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
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">User</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Email</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Role</th>
                        <th class="px-10 py-6 text-right text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-background">
                    @forelse($users as $user)
                        <tr class="transition-colors hover:bg-background/30">
                            <td class="px-10 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="h-10 w-10 flex items-center justify-center rounded-xl bg-muted/30 text-primary font-bold border border-border">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="font-bold text-foreground">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-sm font-medium text-muted-foreground/70">{{ $user->email }}</td>
                            <td class="px-10 py-6">
                                <span class="rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-widest {{ $user->is_admin ? 'bg-primary/10 text-primary border border-primary/20' : 'bg-muted/30 text-muted-foreground border border-border' }}">{{ $user->is_admin ? 'Admin' : 'User' }}</span>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="rounded-xl border border-border px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-muted-foreground hover:text-primary">Edit</a>
                                    @if($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-xl border border-rose-100 px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-rose-600 hover:bg-rose-50">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-10 py-16 text-center text-sm text-muted-foreground">Belum ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-admin-layout>
