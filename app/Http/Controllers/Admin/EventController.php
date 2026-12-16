<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('kategoriEvent')->withCount('pendaftarans')->latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }
    public function create()
    {
        $kategoris = KategoriEvent::orderBy('nama_kategori')->get();
        return view('admin.events.create', compact('kategoris'));
    }
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['slug'] = $this->buatSlug($data['nama_event']);
        Event::create($data);
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil ditambahkan.');
    }
    public function edit(Event $event)
    {
        $kategoris = KategoriEvent::orderBy('nama_kategori')->get();
        return view('admin.events.edit', compact('event', 'kategoris'));
    }
    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Kuota baru tidak boleh lebih kecil dari tiket yang sudah terjual
        $terpakai = (int) $event->pendaftarans()
            ->where('status', '!=', 'batal')
            ->sum('jumlah_tiket');

        if ($data['kuota'] < $terpakai) {
             return back()->withInput()->withErrors([
                'kuota' => "Kuota tidak boleh kurang dari tiket yang sudah terjual ({$terpakai}).",
            ]);
        }
        if ($data['nama_event'] !== $event->nama_event) {
            $data['slug'] = $this->buatSlug($data['nama_event'], $event->id);
        }
        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }
    public function destroy(Event $event)
    {
        if ($event->pendaftarans()->exists()) {
            return back()->with('error', 'Event tidak bisa dihapus karena sudah ada peserta yang mendaftar.');
        }
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus.');
    }
    private function rules(): array
    {
        return [
            'kategori_event_id' => ['required', 'exists:kategori_events,id'],
            'nama_event' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'lokasi' => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai'   => ['required', 'date', 'after:tanggal_mulai'],
            'harga_tiket' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'kuota' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,open,closed,selesai'],
        ];
    }
    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
            'kuota.min' => 'Kuota minimal 1.',
            'harga_tiket.min' => 'Harga tiket tidak boleh negatif.',
        ];
    }
    private function buatSlug(string $nama, ?int $ignoreId = null): string
    {
        $dasar = Str::slug($nama);
        $slug = $dasar;
        $i = 2;
        while (Event::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $dasar.'-'.$i++;
        }
        return $slug;
    }
}