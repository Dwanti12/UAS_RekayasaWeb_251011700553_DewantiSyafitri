<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Peserta</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm rounded-lg p-6">
                <p class="text-gray-700">Halo, <strong>{{ auth()->user()->name }}</strong>!</p>
                <p class="text-gray-500 text-sm">Total pendaftaran Anda: {{ $totalPendaftaran }}</p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold text-lg mb-4">Event yang Tersedia</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($events as $event)
                        <div class="border rounded-lg p-4">
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">{{ $event->kategoriEvent->nama_kategori }}</span>
                            <h4 class="font-semibold mt-2">{{ $event->nama_event }}</h4>
                            <p class="text-sm text-gray-500">{{ $event->lokasi }}</p>
                            <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }}</p>
                            <p class="text-sm mt-2">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }} &middot; Kuota {{ $event->kuota }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">Belum ada event yang dibuka.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>