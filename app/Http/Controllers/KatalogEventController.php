<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogEventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('kategori')
            ->withCount('peserta')
            ->where('tanggal_mulai', '>', now())           // hanya event yang akan datang
            // when(): bagian ini hanya dijalankan kalau input pencarian/filter diisi
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('judul', 'like', '%' . $request->q . '%');
            })
            ->when($request->filled('kategori'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori);
            })
            ->orderBy('tanggal_mulai')
            ->paginate(9)
            ->withQueryString();   // supaya pencarian/filter tidak hilang saat pindah halaman

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('user.event.index', compact('events', 'kategori'));
    }

    public function show(Event $event)
    {
        $event->load('kategori')->loadCount('peserta');

        // apakah user yang sedang login sudah terdaftar di event ini?
        $sudahDaftar = $event->peserta()->whereKey(Auth::id())->exists();

        return view('user.event.show', compact('event', 'sudahDaftar'));
    }
}