<?php
namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Peserta;
class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalEvent = Event::count();
        $totalKategori = KategoriEvent::count();
        $totalPeserta = Peserta::count();
        $totalPendaftaran = Pendaftaran::count();
        $pembayaranMenunggu = Pembayaran::where('status', 'menunggu')->count();
        $eventTerbaru = Event::with('kategoriEvent')->latest()->take(5)->get();
        return view('admin.dashboard', compact('totalEvent','totalKategori','totalPeserta','totalPendaftaran','pembayaranMenunggu','eventTerbaru'));
    }
}