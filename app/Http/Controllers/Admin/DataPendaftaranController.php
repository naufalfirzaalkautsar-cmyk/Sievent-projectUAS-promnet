<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class DataPendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $pendaftaran = Pendaftaran::with(['user', 'event.kategori'])
            // cari berdasarkan nama/email/NIM mahasiswa ATAU judul event
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->q;

                $query->where(function ($sub) use ($q) {
                    $sub->whereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%$q%")
                          ->orWhere('email', 'like', "%$q%")
                          ->orWhere('nim', 'like', "%$q%");
                    })->orWhereHas('event', function ($e) use ($q) {
                        $e->where('judul', 'like', "%$q%");
                    });
                });
            })
            // filter berdasarkan satu event
            ->when($request->filled('event'), function ($query) use ($request) {
                $query->where('event_id', $request->event);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $events = Event::orderBy('judul')->get(['id', 'judul']);

        return view('admin.pendaftaran.index', compact('pendaftaran', 'events'));
    }
}