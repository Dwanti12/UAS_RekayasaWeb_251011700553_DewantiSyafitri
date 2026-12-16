<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $kategoris = KategoriEvent::when($search, fn($q) => $q->where('nama_kategori', 'like', "%{$search}%"))
            ->withCount('events')
            ->latest()->paginate(10)->withQueryString();
        return view('admin.kategoris.index', compact('kategoris', 'search'));
    }

    public function create()
    {
        return view('admin.kategoris.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_events,nama_kategori',
            'deskripsi' => 'nullable|string',
        ]);
        KategoriEvent::create($request->only('nama_kategori', 'deskripsi'));
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil ditambah!');
    }

    public function show(KategoriEvent $kategori)
    {
        return view('admin.kategoris.show', compact('kategori'));
    }

    public function edit(KategoriEvent $kategori)
    {
        return view('admin.kategoris.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriEvent $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori_events,nama_kategori,'.$kategori->id,
            'deskripsi' => 'nullable|string',
        ]);
        $kategori->update($request->only('nama_kategori', 'deskripsi'));
        return redirect()->route('admin.kategoris.index')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(KategoriEvent $kategori)
    {
        if ($kategori->events()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus, masih dipakai event!');
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}