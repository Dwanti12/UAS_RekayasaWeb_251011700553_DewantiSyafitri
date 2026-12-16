<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800">
                <span class="h-6 w-1.5 rounded-full bg-pink-400"></span>
                Kelola Event 🌸
            </h2>
            <a href="{{ route('admin.events.create') }}" class="rounded-full bg-pink-600 px-5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-pink-700">+ Tambah Event</a>
        </div>
    </x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <x-flash />
            <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
                <div class="bg-gradient-to-r from-pink-50 to-rose-100 px-6 py-4">
                    <h3 class="font-semibold text-slate-800">Daftar Semua Event</h3>
                    <p class="text-sm text-slate-500">Total {{ $events->total() }} event terdaftar</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-700">
                        <thead class="bg-pink-50 text-pink-900">
                            <tr><th class="px-6 py-3 font-semibold">Nama Event</th><th class="px-4 py-3 font-semibold">Kategori</th><th class="px-4 py-3 font-semibold">Tanggal</th><th class="px-4 py-3 font-semibold">Harga</th><th class="px-4 py-3 font-semibold">Kuota</th><th class="px-4 py-3 font-semibold">Status</th><th class="px-6 py-3 text-right font-semibold">Aksi</th></tr>
                        </thead>
                        <tbody class="divide-y divide-pink-50">
                            @forelse ($events as $event)
                                <tr class="hover:bg-pink-50/50">
                                    <td class="px-6 py-3"><p class="font-medium text-slate-800">{{ $event->nama_event }}</p><p class="text-xs text-slate-400">{{ $event->lokasi }}</p></td>
                                    <td class="px-4 py-3"><span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-700">{{ $event->kategoriEvent->nama_kategori }}</span></td>
                                    <td class="px-4 py-3">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $event->pendaftarans_count }} pendaftar / {{ $event->kuota }}</td>
                                    <td class="px-4 py-3"><x-status-badge :status="$event->status" /></td>
                                    <td class="px-6 py-3"><div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded-full border border-pink-200 bg-white px-4 py-1.5 text-xs font-medium text-pink-700 transition hover:bg-pink-50">Edit</a>
                                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Yakin ingin menghapus event &quot;{{ $event->nama_event }}&quot;?')">@csrf @method('DELETE')<button type="submit" class="rounded-full border border-rose-200 bg-white px-4 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-50">Hapus</button></form>
                                    </div></td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="px-6 py-10 text-center text-slate-400">Belum ada event. Klik "Tambah Event" untuk membuat yang pertama 🌷</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-4">{{ $events->links() }}</div>
        </div>
    </div>
</x-app-layout>