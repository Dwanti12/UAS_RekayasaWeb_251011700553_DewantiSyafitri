<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    <div class="py-8 bg-[#FFF5F7]">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- JUDUL KAYA KELOLA EVENT --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-1.5 h-7 bg-pink-500 rounded-full"></span>
                    <h2 class="text-xl font-bold text-gray-800">Dashboard Admin 🌸</h2>
                </div>
                <a href="{{ route('admin.events.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow">
                    + Tambah Event
                </a>
            </div>

            {{-- CARDS --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                <div class="bg-white rounded-xl p-5 shadow-sm border border-pink-100">
                    <p class="text-gray-500 text-sm">Total Event</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalEvent }}</p>
                    <p class="text-pink-500 text-xs mt-1">Semua event</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-pink-100">
                    <p class="text-gray-500 text-sm">Total Kategori</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalKategori }}</p>
                    <p class="text-pink-500 text-xs mt-1">Kategori aktif</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-pink-100">
                    <p class="text-gray-500 text-sm">Total Peserta</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalPeserta }}</p>
                    <p class="text-pink-500 text-xs mt-1">Akun peserta</p>
                </div>
                <div class="bg-white rounded-xl p-5 shadow-sm border border-pink-100">
                    <p class="text-gray-500 text-sm">Total Pendaftaran</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $totalPendaftaran }}</p>
                    <p class="text-pink-500 text-xs mt-1">Semua pendaftaran</p>
                </div>
                <div class="bg-pink-600 text-white rounded-xl p-5 shadow-sm">
                    <p class="text-pink-100 text-sm">Pembayaran Menunggu</p>
                    <p class="text-3xl font-bold mt-1">{{ $pembayaranMenunggu }}</p>
                    <p class="text-pink-200 text-xs mt-1">Perlu dicek</p>
                </div>
            </div>

            {{-- EVENT TERBARU - SAMAIN KAYA KELOLA EVENT --}}
            <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-hidden">
                <div class="px-6 py-4 bg-pink-50/60">
                    <h3 class="font-bold text-gray-800">Event Terbaru</h3>
                    <p class="text-gray-500 text-sm">Total {{ $totalEvent }} event terdaftar</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="bg-pink-50 text-pink-900 font-semibold">
                                <th class="px-6 py-3">Nama Event</th>
                                <th class="px-6 py-3">Kategori</th>
                                <th class="px-6 py-3">Tanggal</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($eventTerbaru as $event)
                                <tr class="border-b border-pink-50 hover:bg-pink-50/30">
                                    <td class="px-6 py-3 font-medium text-gray-800">{{ $event->nama_event }}</td>
                                    <td class="px-6 py-3">
                                        <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-medium">
                                            {{ $event->kategoriEvent->nama_kategori }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-gray-600">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }}</td>
                                    <td class="px-6 py-3">
                                        @if(strtolower($event->status) == 'open')
                                            <span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-xs font-medium">Open</span>
                                        @elseif(strtolower($event->status) == 'draft')
                                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-medium">Draft</span>
                                        @else
                                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-medium">{{ ucfirst($event->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-6 text-center text-gray-500">Belum ada event.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-3 text-right">
                    <a href="{{ route('admin.events.index') }}" class="text-pink-600 hover:text-pink-700 text-sm font-semibold">Lihat Semua →</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>