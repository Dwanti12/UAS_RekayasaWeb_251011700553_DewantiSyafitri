<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold tracking-tight text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Kelola Kategori 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><x-flash />
        <div class="flex flex-col sm:flex-row justify-between gap-3 mb-4">
            <form method="GET" class="flex gap-2"><input name="search" value="{{ $search ?? '' }}" placeholder="Cari kategori..." class="rounded-full border-pink-200 focus:border-pink-500 focus:ring-pink-500 text-sm px-4 py-2 w-64"><button class="bg-pink-600 hover:bg-pink-700 text-white text-sm px-5 py-2 rounded-full font-semibold">Cari</button></form>
            <a href="{{ route('admin.kategoris.create') }}" class="bg-pink-600 hover:bg-pink-700 text-white text-sm px-5 py-2 rounded-full font-semibold text-center">+ Tambah Kategori</a>
        </div>
        <div class="overflow-hidden rounded-2xl border border-pink-100 bg-white shadow-sm">
            <div class="bg-gradient-to-r from-pink-50 to-rose-100 px-6 py-4"><h3 class="font-semibold text-slate-800">Daftar Kategori</h3><p class="text-sm text-slate-500">Total: {{ $kategoris->total() }} kategori</p></div>
            <div class="overflow-x-auto"><table class="w-full text-left text-sm text-slate-700"><thead class="bg-pink-50 text-pink-900"><tr><th class="px-6 py-3 font-semibold">Nama Kategori</th><th class="px-4 py-3 font-semibold">Deskripsi</th><th class="px-4 py-3 font-semibold">Jumlah Event</th><th class="px-6 py-3 font-semibold">Aksi</th></tr></thead>
            <tbody class="divide-y divide-pink-50">
                @forelse($kategoris as $k)<tr class="hover:bg-pink-50/50"><td class="px-6 py-3 font-semibold text-pink-700">{{ $k->nama_kategori }}</td><td class="px-4 py-3 text-slate-500">{{ $k->deskripsi ?? '-' }}</td><td class="px-4 py-3"><span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs font-medium">{{ $k->events_count ?? $k->events()->count() }} event</span></td>
                <td class="px-6 py-3 flex gap-1"><a href="{{ route('admin.kategoris.show', $k->id) }}" class="text-xs bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-full">Lihat</a><a href="{{ route('admin.kategoris.edit', $k->id) }}" class="text-xs bg-amber-100 text-amber-700 hover:bg-amber-200 px-3 py-1.5 rounded-full">Edit</a><form action="{{ route('admin.kategoris.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">@csrf @method('DELETE')<button class="text-xs bg-red-100 text-red-700 hover:bg-red-200 px-3 py-1.5 rounded-full">Hapus</button></form></td></tr>
                @empty<tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Belum ada kategori. Yuk tambah dulu 🌷</td></tr>@endforelse
            </tbody></table></div>
        </div><div class="mt-4">{{ $kategoris->links() }}</div>
    </div></div>
</x-app-layout>