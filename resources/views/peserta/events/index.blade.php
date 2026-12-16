<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Daftar Event 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><x-flash />
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($events as $event)
                @php $sisa = max(0, $event->kuota - (int) $event->terpakai); $terdaftar = in_array($event->id, $sudahDaftar); @endphp
                <div class="flex flex-col overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
                    <div class="bg-gradient-to-r from-pink-50 to-rose-100 px-5 py-4"><span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-700">{{ $event->kategoriEvent->nama_kategori }}</span><h3 class="mt-2 font-semibold tracking-tight text-slate-800">{{ $event->nama_event }}</h3></div>
                    <div class="flex flex-1 flex-col p-5 text-sm text-slate-600">
                        <p class="mb-3">{{ $event->deskripsi }}</p>
                        <p>📅 {{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }}</p>
                        <p class="mt-1">📍 {{ $event->lokasi }}</p>
                        <div class="mt-4 flex items-center justify-between"><p class="text-lg font-semibold text-pink-700">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</p><span class="text-xs text-slate-500">Sisa kuota: {{ $sisa }}</span></div>
                        <div class="mt-4">
                            @if ($terdaftar)<span class="inline-flex w-full justify-center rounded-full bg-emerald-100 px-4 py-2 text-sm font-medium text-emerald-700">Sudah terdaftar ✓</span>
                            @elseif ($sisa <= 0)<span class="inline-flex w-full justify-center rounded-full bg-rose-100 px-4 py-2 text-sm font-medium text-rose-700">Kuota habis</span>
                            @else<a href="{{ route('peserta.events.daftar', $event) }}" class="inline-flex w-full justify-center rounded-full bg-pink-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-pink-700">Daftar Sekarang</a>@endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-pink-100 bg-white p-10 text-center text-slate-400 shadow-sm">Belum ada event yang dibuka 🌷</div>
            @endforelse
        </div>
    </div></div>
</x-app-layout>