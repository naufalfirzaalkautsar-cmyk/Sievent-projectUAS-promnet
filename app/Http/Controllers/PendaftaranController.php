<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index()
    {
        // events() = relasi many-to-many di model User (event yang diikuti user ini)
        $events = Auth::user()->events()
            ->with('kategori')
            ->orderBy('tanggal_mulai')
            ->paginate(9);

        return view('user.event.saya', compact('events'));
    }

    public function store(Event $event)
    {
        $user = Auth::user();

        $pesanError = DB::transaction(function () use ($event, $user) {
            $event = Event::whereKey($event->id)->lockForUpdate()->first();

            if (now()->greaterThan($event->batas_daftar)) {
                return 'Pendaftaran untuk event ini sudah ditutup.';
            }

            if ($event->peserta()->whereKey($user->id)->exists()) {
                return 'Kamu sudah terdaftar di event ini.';
            }

            if ($event->peserta()->count() >= $event->kuota) {
                return 'Maaf, kuota event ini sudah penuh.';
            }

            $event->peserta()->attach($user->id);

            return null;
        });

        if ($pesanError) {
            return back()->with('error', $pesanError);
        }

        return back()->with('success', 'Berhasil mendaftar di event "' . $event->judul . '".');
    }

    public function destroy(Event $event)
    {
        $user = Auth::user();

        if ($event->tanggal_mulai->isPast()) {
            return back()->with('error', 'Event sudah dimulai, pendaftaran tidak bisa dibatalkan.');
        }

        $terhapus = $event->peserta()->detach($user->id);

        if ($terhapus === 0) {
            return back()->with('error', 'Kamu belum terdaftar di event ini.');
        }

        return back()->with('success', 'Pendaftaran event "' . $event->judul . '" dibatalkan.');
    }
}