<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function beranda()
    {
        // Galeri poster: event mendatang, yang paling dekat tampil dulu
        $events = Event::where('tanggal_mulai', '>', now())
            ->orderBy('tanggal_mulai')
            ->paginate(12);

        return view('user.home', compact('events'));
    }
}