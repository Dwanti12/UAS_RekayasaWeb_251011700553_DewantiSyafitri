<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8 bg-[#FFF5F7]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- JUDUL + HALO --}}
            <div class="flex items-center gap-3">
                <span class="w-1.5 h-7 bg-pink-500 rounded-full"></span>
                <h2 class="text-xl font-bold text-gray-800">Dashboard Peserta 🌸</h2>
            </div>

            {{-- CARD HALO --}}
            <div class="bg-white rounded-xl shadow-sm border border-pink-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-gray-800 text-lg">Halo, <strong class="text-pink-600">{{ auth()->user()->name }}</strong>! 👋</p>
                    <p class="text-gray-500 text-sm mt-1">Total pendaftaran Anda: <span class="font-bold text-gray-800">{{ $totalPendaftaran }}</span> event</p>
                </div>
                <a href="{{ route('peserta.events.index') ?? '#' }}" class="hidden sm:block bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow">
                    Cari Event →
                </a>
            </div>

            {{-- EVENT YANG TERSEDIA --}}
            <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-hidden">
                <div class="px-6 py-4 bg-pink-50/60">
                    <h3 class="font-bold text-gray-800">Event yang Tersedia</h3>
                    <p class="text-gray-500 text-sm">Pilih event yang kamu mau ikuti</p>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($events as $event)
                            <div class="border border-pink-100 rounded-xl p-5 hover:shadow-md hover:border-pink-200 transition bg-white">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs bg-purple-100 text-purple-700 px-3 py-1 rounded-full font-medium">{{ $event->kategoriEvent->nama_kategori }}</span>
                                    <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-medium">Open</span>
                                </div>
                                <h4 class="font-bold text-gray-800 text-lg mt-3">{{ $event->nama_event }}</h4>
                                <p class="text-sm text-gray-500 mt-1">📍 {{ $event->lokasi }}</p>
                                <p class="text-sm text-gray-500">📅 {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }}</p>
                                <div class="flex items-center justify-between mt-4 pt-4 border-t border-pink-50">
                                    <p class="text-sm"><span class="font-bold text-pink-600">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</span> <span class="text-gray-400">· Kuota {{ $event->kuota }}</span></p>
                                    <a href="{{ route('peserta.events.index') ?? '#' }}" class="text-pink-600 hover:text-pink-700 text-sm font-semibold">Daftar →</a>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 col-span-2 text-center py-6">Belum ada event yang dibuka.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>