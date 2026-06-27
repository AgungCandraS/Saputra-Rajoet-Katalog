<x-admin-layout>
    @section('title', 'Manajemen Komentar')

    <div class="space-y-8 animate-fade-in">
        <div class="flex items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">Interaksi Produk</div>
                <h1 class="font-display text-4xl font-bold tracking-tighter text-foreground">Daftar Komentar</h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground/60">Moderasi komentar pengunjung sebelum ditampilkan pada halaman produk.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="overflow-hidden rounded-[3rem] border border-border bg-card shadow-sm">
            <table class="w-full text-left">
                <thead class="border-b border-background bg-muted/30">
                    <tr>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">User</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Komentar</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Produk</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground text-center">Status</th>
                        <th class="px-10 py-6 text-right text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-background">
                    @forelse($comments as $comment)
                        <tr class="transition-colors hover:bg-background/30">
                            <td class="px-10 py-6 font-bold text-foreground">{{ $comment->user_name }}</td>
                            <td class="px-10 py-6">
                                <div class="text-sm text-foreground leading-relaxed max-w-[300px]">{{ $comment->content }}</div>
                                <div class="flex items-center gap-1 mt-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="{{ $i <= $comment->rating ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="{{ $i <= $comment->rating ? 'text-amber-400' : 'text-muted-foreground/20' }}"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @endfor
                                </div>
                            </td>
                            <td class="px-10 py-6 text-[10px] font-bold text-muted-foreground uppercase tracking-widest">{{ $comment->product->name ?? 'N/A' }}</td>
                            <td class="px-10 py-6">
                                <div class="flex justify-center">
                                    <span class="rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-widest {{ $comment->is_approved ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-primary/10 text-primary animate-pulse' }}">{{ $comment->is_approved ? 'Approved' : 'Pending' }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if(!$comment->is_approved)
                                        <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
                                            @csrf
                                            <button class="rounded-xl bg-primary px-4 py-2 text-[9px] font-bold uppercase tracking-[0.25em] text-primary-foreground hover:bg-primary/90 transition-all">Approve</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl border border-rose-100 px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-10 py-16 text-center text-sm text-muted-foreground">Belum ada komentar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $comments->links() }}
    </div>
</x-admin-layout>
