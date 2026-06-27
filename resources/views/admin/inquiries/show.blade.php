<x-admin-layout>
    @section('title', 'Detail Pesan')

    <div class="max-w-4xl space-y-10 animate-fade-in">
        <div class="flex items-center justify-between gap-6">
            <div class="space-y-2">
                <a href="{{ route('admin.inquiries.index') }}" class="inline-flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-primary hover:translate-x-[-4px] transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                    Kembali
                </a>
                <h1 class="text-4xl font-display font-bold text-foreground leading-[0.9] tracking-tighter mt-4">Pesan Dari {{ $inquiry->name }}</h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-muted-foreground mt-3 opacity-60">Diterima pada {{ $inquiry->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div class="bg-card rounded-[3rem] overflow-hidden shadow-sm border border-border">
            <div class="p-12 space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Email Pengirim</label>
                        <p class="text-lg font-bold text-foreground">{{ $inquiry->email }}</p>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Nomor Telepon</label>
                        <p class="text-lg font-bold text-foreground">{{ $inquiry->phone ?? '-' }}</p>
                    </div>
                </div>

                <div class="h-[1px] bg-background"></div>

                <div class="space-y-4">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Subjek</label>
                    <p class="text-xl font-display font-bold text-foreground">{{ $inquiry->subject ?? 'No Subject' }}</p>
                </div>

                <div class="space-y-4">
                    <label class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60">Isi Pesan</label>
                    <div class="p-8 rounded-[2rem] bg-background/50 border border-border text-foreground leading-relaxed">
                        {{ $inquiry->message }}
                    </div>
                </div>

                <div class="pt-10 border-t border-background space-y-6">
                    <div class="flex flex-wrap gap-4">
                        @if($inquiry->phone)
                            @php
                                $phone = preg_replace('/[^0-9]/', '', $inquiry->phone);
                                if (str_starts_with($phone, '0')) {
                                    $phone = '62' . substr($phone, 1);
                                }
                                $waText = urlencode("Halo {$inquiry->name}, terima kasih sudah menghubungi Saputra Rajoet. Kami merespon pesan Anda mengenai: {$inquiry->message}");
                            @endphp
                            <a href="https://wa.me/{{ $phone }}?text={{ $waText }}" target="_blank"
                               class="inline-flex items-center gap-3 rounded-full bg-emerald-600 px-10 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-white shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                                Balas via WhatsApp
                            </a>
                        @endif
                        @if($inquiry->email && $inquiry->email !== 'visitor@saputrarajoet.local')
                            <a href="mailto:{{ $inquiry->email }}"
                               class="inline-flex items-center gap-3 rounded-full border border-border bg-card px-10 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-muted-foreground hover:text-primary hover:border-primary/30 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                Balas via Email
                            </a>
                        @endif
                        <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-3 rounded-full border border-rose-100 px-10 py-4 text-[10px] font-bold uppercase tracking-[0.25em] text-rose-500 hover:bg-rose-50 hover:border-rose-300 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                Hapus Pesan
                            </button>
                        </form>
                    </div>

                    <div class="rounded-2xl bg-muted/20 border border-border px-8 py-5 flex flex-wrap gap-8">
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60 mb-1">Kontak Resmi Toko</div>
                            <div class="text-sm font-bold text-foreground">WA: {{ \App\Models\Setting::get('whatsapp_display', '-') }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold uppercase tracking-widest text-muted-foreground/60 mb-1">Email Resmi</div>
                            <div class="text-sm font-bold text-foreground">{{ \App\Models\Setting::get('contact_email', '-') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
