<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Detail Kategori 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-2xl px-4">
        <div class="bg-white rounded-2xl border border-pink-100 shadow-sm p-6">
            <h3 class="text-xl font-bold text-pink-700">{{ $kategori->nama_kategori }}</h3>
            <p class="text-slate-500 mt-2">{{ $kategori->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
            <p class="mt-4 text-sm">Jumlah Event: <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full font-medium">{{ $kategori->events()->count() }} event</span></p>
            <div class="flex gap-2 mt-6"><a href="{{ route('admin.kategoris.edit', $kategori->id) }}" class="bg-amber-100 text-amber-700 px-5 py-2 rounded-full text-sm font-semibold">Edit</a><a href="{{ route('admin.kategoris.index') }}" class="bg-slate-100 px-5 py-2 rounded-full text-sm font-semibold">Kembali</a></div>
        </div>
    </div></div>
</x-app-layout>