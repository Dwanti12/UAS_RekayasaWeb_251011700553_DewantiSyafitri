<?php
namespace App\Http\Controllers;
use App\Models\Event;
class PesertaDashboardController extends Controller
{
    public function index()
    {
        $events = Event::where('status', 'open')
            ->where('tanggal_mulai', '>=', now()->toDateString())
            ->orderBy('tanggal_mulai')
            ->take(3)
            ->get();
        $peserta = auth()->user()->peserta;
        $totalPendaftaran = $peserta ? $peserta->pendaftarans()->count() : 0;
        return view('peserta.dashboard', compact('events', 'totalPendaftaran'));
    }
}