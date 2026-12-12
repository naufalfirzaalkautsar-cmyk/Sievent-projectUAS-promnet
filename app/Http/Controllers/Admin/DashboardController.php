<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEvent     = Event::count();
        $eventMendatang = Event::where('tanggal_mulai', '>', now())->count();
        $totalKategori  = Kategori::count();
        $totalPendaftar = Pendaftaran::count();

        // 5 event terdekat beserta jumlah pesertanya
        $eventTerdekat = Event::withCount('peserta')
            ->where('tanggal_mulai', '>', now())
            ->orderBy('tanggal_mulai')
            ->take(5)
            ->get();

        // 5 pendaftaran paling baru
        $pendaftaranTerbaru = Pendaftaran::with(['user', 'event'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalEvent', 'eventMendatang', 'totalKategori', 'totalPendaftar',
            'eventTerdekat', 'pendaftaranTerbaru'
        ));
    }
}