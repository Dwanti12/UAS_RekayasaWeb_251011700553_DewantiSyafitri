<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Riwayat Pendaftaran Saya 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><x-flash />
        <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-pink-50 to-rose-100 px-6 py-4"><h3 class="font-semibold text-slate-800">Tiket Saya</h3><p class="text-sm text-slate-500">Simpan kode tiket untuk ditunjukkan saat acara.</p></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm text-slate-700"><thead class="bg-pink-50 text-pink-900"><tr><th class="px-6 py-3 font-semibold">Kode Tiket</th><th class="px-4 py-3 font-semibold">Nama Event</th><th class="px-4 py-3 font-semibold">Jumlah</th><th class="px-4 py-3 font-semibold">Total</th><th class="px-4 py-3 font-semibold">Status</th><th class="px-6 py-3 font-semibold">Tgl Daftar</th></tr></thead><tbody class="divide-y divide-pink-50">
                @forelse ($pendaftarans as $p)<tr class="hover:bg-pink-50/50"><td class="px-6 py-3 font-mono font-semibold text-pink-700">{{ $p->kode_tiket }}</td><td class="px-4 py-3">{{ $p->event->nama_event }}</td><td class="px-4 py-3">{{ $p->jumlah_tiket }} tiket</td><td class="px-4 py-3">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td><td class="px-4 py-3"><x-status-badge :status="$p->status" /></td><td class="px-6 py-3">{{ \Carbon\Carbon::parse($p->tanggal_daftar)->format('d M Y, H:i') }}</td></tr>
                @empty<tr><td colspan="6" class="px-6 py-10 text-center text-slate-400">Anda belum mendaftar event apa pun. Yuk <a href="{{ route('peserta.events.index') }}" class="font-medium text-pink-600 underline">cari event</a> 🌷</td></tr>@endforelse
            </tbody></table></div>
        </div><div class="mt-4">{{ $pendaftarans->links() }}</div>
    </div></div>
</x-app-layout>