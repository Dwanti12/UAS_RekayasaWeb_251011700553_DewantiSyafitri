<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-gray-500 text-sm">Total Event</p><p class="text-3xl font-bold">{{ $totalEvent }}</p></div>
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-gray-500 text-sm">Total Kategori</p><p class="text-3xl font-bold">{{ $totalKategori }}</p></div>
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-gray-500 text-sm">Total Peserta</p><p class="text-3xl font-bold">{{ $totalPeserta }}</p></div>
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-gray-500 text-sm">Total Pendaftaran</p><p class="text-3xl font-bold">{{ $totalPendaftaran }}</p></div>
                <div class="bg-white shadow-sm rounded-lg p-6"><p class="text-gray-500 text-sm">Pembayaran Menunggu</p><p class="text-3xl font-bold">{{ $pembayaranMenunggu }}</p></div>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Event Terbaru</h3>
                <table class="w-full text-left text-sm">
                    <thead><tr class="border-b"><th class="py-2">Nama Event</th><th>Kategori</th><th>Tanggal</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($eventTerbaru as $event)
                            <tr class="border-b"><td class="py-2">{{ $event->nama_event }}</td><td>{{ $event->kategoriEvent->nama_kategori }}</td><td>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }}</td><td>{{ ucfirst($event->status) }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-gray-500">Belum ada event.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>