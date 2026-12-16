<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Konfirmasi Pendaftaran 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8"><x-flash />
        <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm" x-data="{ jumlah: {{ (int) old('jumlah_tiket', 1) }}, harga: {{ (int) $event->harga_tiket }} }">
            <div class="bg-gradient-to-r from-pink-50 to-rose-100 px-6 py-4"><span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-medium text-violet-700">{{ $event->kategoriEvent->nama_kategori }}</span><h3 class="mt-2 font-semibold tracking-tight text-slate-800">{{ $event->nama_event }}</h3><p class="text-sm text-slate-500">{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y, H:i') }} &middot; {{ $event->lokasi }}</p></div>
            <form method="POST" action="{{ route('peserta.events.store', $event) }}" enctype="multipart/form-data" class="space-y-5 p-6">@csrf
                <div class="grid grid-cols-2 gap-4 text-sm"><div class="rounded-xl bg-pink-50 p-4"><p class="text-slate-500">Harga per tiket</p><p class="font-semibold text-slate-800">Rp {{ number_format($event->harga_tiket, 0, ',', '.') }}</p></div><div class="rounded-xl bg-violet-50 p-4"><p class="text-slate-500">Sisa kuota</p><p class="font-semibold text-slate-800">{{ $sisaKuota }} tiket</p></div></div>
                <div><label for="jumlah_tiket" class="block text-sm font-medium text-slate-700">Jumlah Tiket</label><input id="jumlah_tiket" type="number" name="jumlah_tiket" min="1" max="{{ min(10, $sisaKuota) }}" x-model.number="jumlah" class="mt-1 block w-full rounded-xl border-pink-200 text-sm focus:border-pink-400 focus:ring-pink-300">@error('jumlah_tiket') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror</div>
                <div class="rounded-xl border border-pink-100 bg-gradient-to-r from-pink-50 to-rose-50 p-4"><p class="text-sm text-slate-500">Total Harga</p><p class="text-2xl font-semibold text-pink-700" x-text="'Rp ' + ((jumlah || 0) * harga).toLocaleString('id-ID')"></p></div>
                <div>
                    <label for="bukti_pembayaran" class="block text-sm font-medium text-slate-700">Bukti Pembayaran (JPG/PNG/PDF, maks 2MB)</label>
                    <input id="bukti_pembayaran" type="file" name="bukti_pembayaran" accept=".jpg,.png,.pdf" class="mt-1 block w-full rounded-xl border border-pink-200 p-2 text-sm">
                    <p class="mt-1 text-xs text-slate-500">Boleh dikosongkan dulu, bisa upload nanti.</p>
                    @error('bukti_pembayaran') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="flex items-center gap-3"><button type="submit" class="rounded-full bg-pink-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-pink-700">Konfirmasi Pendaftaran</button><a href="{{ route('peserta.events.index') }}" class="rounded-full border border-pink-200 bg-white px-6 py-2.5 text-sm font-medium text-pink-700 transition hover:bg-pink-50">Batal</a></div>
            </form>
        </div>
    </div></div>
</x-app-layout>