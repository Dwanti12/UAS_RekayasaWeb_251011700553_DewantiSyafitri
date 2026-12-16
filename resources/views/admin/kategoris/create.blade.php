<x-app-layout>
    <x-slot name="header"><h2 class="flex items-center gap-3 text-xl font-semibold text-slate-800"><span class="h-6 w-1.5 rounded-full bg-pink-400"></span>Tambah Kategori 🌸</h2></x-slot>
    <div class="bg-gradient-to-b from-pink-50/60 to-white py-8"><div class="mx-auto max-w-2xl px-4"><x-flash />
        <div class="bg-white rounded-2xl border border-pink-100 shadow-sm p-6">
            <form action="{{ route('admin.kategoris.store') }}" method="POST">@csrf
                <label class="text-sm font-semibold text-slate-700">Nama Kategori</label>
                <input name="nama_kategori" value="{{ old('nama_kategori') }}" required placeholder="cth: Seminar, Workshop, Webinar" class="mt-1 w-full rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500">
                @error('nama_kategori')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                <label class="text-sm font-semibold text-slate-700 mt-4 block">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat kategori..." class="mt-1 w-full rounded-xl border-pink-200 focus:border-pink-500 focus:ring-pink-500">{{ old('deskripsi') }}</textarea>
                <div class="flex gap-2 mt-6"><button class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2.5 rounded-full font-semibold text-sm">Simpan</button><a href="{{ route('admin.kategoris.index') }}" class="bg-slate-100 hover:bg-slate-200 px-6 py-2.5 rounded-full font-semibold text-sm">Batal</a></div>
            </form>
        </div>
    </div></div>
</x-app-layout>