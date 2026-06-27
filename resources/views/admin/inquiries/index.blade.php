<x-admin-layout>
    @section('title', 'Pesan Masuk')

    <div class="space-y-8 animate-fade-in">
        <div class="flex items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 rounded-full border border-primary/20 bg-primary/10 px-3 py-1 text-[9px] font-extrabold uppercase tracking-[0.25em] text-primary">Customer Service</div>
                <h1 class="font-display text-4xl font-bold tracking-tighter text-foreground">Inquiries & Messages</h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground/60">Baca dan respon pesan yang masuk dari pengunjung website.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif

        <div class="overflow-hidden rounded-[3rem] border border-border bg-card shadow-sm">
            <table class="w-full text-left">
                <thead class="border-b border-background bg-muted/30">
                    <tr>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Pengirim</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Subjek</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground text-center">Status</th>
                        <th class="px-10 py-6 text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Waktu</th>
                        <th class="px-10 py-6 text-right text-[10px] font-extrabold uppercase tracking-[0.2em] text-muted-foreground">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-background">
                    @forelse($messages as $msg)
                        <tr class="transition-colors hover:bg-background/30 {{ $msg->is_read ? 'opacity-60' : 'bg-primary/5' }}">
                            <td class="px-10 py-6">
                                <div class="font-bold text-foreground">{{ $msg->name }}</div>
                                <div class="text-[10px] text-muted-foreground/60">{{ $msg->email }}</div>
                            </td>
                            <td class="px-10 py-6">
                                <div class="text-sm font-medium text-foreground truncate max-w-[200px]">{{ $msg->subject ?? 'No Subject' }}</div>
                            </td>
                            <td class="px-10 py-6">
                                <div class="flex justify-center">
                                    <span class="rounded-full px-3 py-1 text-[9px] font-extrabold uppercase tracking-widest {{ $msg->is_read ? 'bg-muted/30 text-muted-foreground' : 'bg-primary/10 text-primary animate-pulse' }}">{{ $msg->is_read ? 'Dibaca' : 'Baru' }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-[10px] font-bold text-muted-foreground uppercase tracking-widest">{{ $msg->created_at->diffForHumans() }}</td>
                            <td class="px-10 py-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.inquiries.show', $msg) }}" class="rounded-xl border border-border px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-muted-foreground hover:text-primary">Buka</a>
                                    <form method="POST" action="{{ route('admin.inquiries.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="rounded-xl border border-rose-100 px-4 py-2 text-[9px] font-bold uppercase tracking-widest text-rose-600 hover:bg-rose-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-10 py-16 text-center text-sm text-muted-foreground">Belum ada pesan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $messages->links() }}
    </div>
</x-admin-layout>
