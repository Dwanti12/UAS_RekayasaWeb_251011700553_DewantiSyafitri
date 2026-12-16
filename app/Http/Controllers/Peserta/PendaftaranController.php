<?php
namespace App\Http\Controllers\Peserta;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pendaftaran;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function events()
    {
        $peserta = auth()->user()->peserta;
        $events = Event::with('kategoriEvent')
            ->withSum(['pendaftarans as terpakai' => fn ($q) => $q->where('status', '!=', 'batal')], 'jumlah_tiket')
            ->where('status', 'open')
            ->where('tanggal_mulai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')->get();
        $sudahDaftar = $peserta ? Pendaftaran::where('peserta_id', $peserta->id)->pluck('event_id')->all() : [];
        return view('peserta.events.index', compact('events', 'sudahDaftar'));
    }

    public function create(Event $event)
    {
        $peserta = auth()->user()->peserta;
        if (! $peserta) return redirect()->route('peserta.events.index')->with('error', 'Data peserta Anda belum lengkap.');
        if ($event->status !== 'open') return redirect()->route('peserta.events.index')->with('error', 'Pendaftaran event ini sudah ditutup.');
        if ($event->tanggal_mulai < now()->toDateString()) return redirect()->route('peserta.events.index')->with('error', 'Pendaftaran ditutup karena tanggal event sudah lewat.');
        if (Pendaftaran::where('event_id', $event->id)->where('peserta_id', $peserta->id)->exists()) {
            return redirect()->route('peserta.pendaftaran.index')->with('error', 'Anda sudah terdaftar di event ini.');
        }
        $sisaKuota = $this->sisaKuota($event);
        if ($sisaKuota <= 0) return redirect()->route('peserta.events.index')->with('error', 'Maaf, kuota event ini sudah habis.');
        return view('peserta.events.daftar', compact('event', 'sisaKuota'));
    }

    public function store(Request $request, Event $event)
    {
        $peserta = auth()->user()->peserta;
        if (! $peserta) return redirect()->route('peserta.events.index')->with('error', 'Data peserta Anda belum lengkap.');
        $request->validate(['jumlah_tiket' => ['required', 'integer', 'min:1', 'max:10']], ['jumlah_tiket.required' => 'Jumlah tiket wajib diisi.','jumlah_tiket.min' => 'Jumlah tiket minimal 1.','jumlah_tiket.max' => 'Jumlah tiket maksimal 10 per pendaftaran.']);
        $jumlah = (int) $request->jumlah_tiket;
        $hasil = DB::transaction(function () use ($event, $peserta, $jumlah) {
            $eventKunci = Event::lockForUpdate()->find($event->id);
            if ($eventKunci->status !== 'open') return ['error' => 'Pendaftaran event ini sudah ditutup.'];
            if (Pendaftaran::where('event_id', $eventKunci->id)->where('peserta_id', $peserta->id)->exists()) return ['error' => 'Anda sudah terdaftar di event ini.'];
            if ($eventKunci->tanggal_mulai < now()->toDateString()) return ['error' => 'Pendaftaran ditutup karena tanggal event sudah lewat.'];
            $sisa = $this->sisaKuota($eventKunci);
            if ($sisa <= 0) return ['error' => 'Maaf, kuota event ini sudah habis.'];
            if ($jumlah > $sisa) return ['error' => "Jumlah tiket melebihi sisa kuota. Sisa kuota tinggal {$sisa}."];
            Pendaftaran::create(['kode_tiket' => $this->buatKodeTiket(),'event_id' => $eventKunci->id,'peserta_id' => $peserta->id,'jumlah_tiket' => $jumlah,'total_harga' => $jumlah * $eventKunci->harga_tiket,'status' => 'pending','tanggal_daftar' => now()]);
            return ['ok' => true];
        });
        if (isset($hasil['error'])) return back()->withInput()->with('error', $hasil['error']);
        return redirect()->route('peserta.pendaftaran.index')->with('success', 'Pendaftaran berhasil! Silakan simpan kode tiket Anda.');
    }

    public function index()
    {
        $peserta = auth()->user()->peserta;
        $pendaftarans = $peserta ? Pendaftaran::with(['event', 'pembayaran'])->where('peserta_id', $peserta->id)->latest()->paginate(10) : Pendaftaran::whereRaw('1 = 0')->paginate(10);
        return view('peserta.pendaftaran.index', compact('pendaftarans'));
    }

    // === BARU: Upload Bukti Pembayaran (JPG/PNG/PDF, maks 2 MB) ===
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_bayar' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'bukti_bayar.required' => 'Pilih file bukti pembayaran dulu.',
            'bukti_bayar.max' => 'Bukti pembayaran maksimal 2 MB.',
            'bukti_bayar.mimes' => 'Bukti harus JPG, PNG, atau PDF.',
        ]);

        $peserta = auth()->user()->peserta;
        if (! $peserta) return back()->with('error', 'Data peserta Anda belum lengkap.');

        $pendaftaran = Pendaftaran::where('id', $id)
            ->where('peserta_id', $peserta->id)
            ->firstOrFail();

        $pembayaran = Pembayaran::firstOrNew(['pendaftaran_id' => $pendaftaran->id]);

        // Hapus file lama kalo upload ulang
        if ($pembayaran->bukti_bayar && Storage::disk('private')->exists($pembayaran->bukti_bayar)) {
            Storage::disk('private')->delete($pembayaran->bukti_bayar);
        }

        // Simpan dengan nama unik di disk privat
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'private');

        $pembayaran->fill([
            'metode_bayar' => $pembayaran->metode_bayar ?? 'transfer',
            'jumlah_bayar' => $pendaftaran->total_harga,
            'bukti_bayar' => $path,
            'status' => 'menunggu',
            'tanggal_bayar' => now(),
        ])->save();

        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    // === BARU: Lihat / Download Bukti (cuma pemilik + admin) ===
    public function lihatBukti($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $user = auth()->user();
        $isAdmin = $user->role === 'admin';
        $isOwner = $user->peserta && $pendaftaran->peserta_id == $user->peserta->id;
        if (! $isAdmin && ! $isOwner) abort(403);

        $pembayaran = Pembayaran::where('pendaftaran_id', $id)->firstOrFail();
        if (! $pembayaran->bukti_bayar || ! Storage::disk('private')->exists($pembayaran->bukti_bayar)) {
            abort(404, 'File bukti tidak ditemukan.');
        }
        return Storage::disk('private')->download($pembayaran->bukti_bayar);
    }

    private function sisaKuota(Event $event): int
    {
        $terpakai = (int) $event->pendaftarans()->where('status', '!=', 'batal')->sum('jumlah_tiket');
        return max(0, $event->kuota - $terpakai);
    }

    private function buatKodeTiket(): string
    {
        do { $kode = 'SMK-'.strtoupper(Str::random(6)); } while (Pendaftaran::where('kode_tiket', $kode)->exists());
        return $kode;
    }
}