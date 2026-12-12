<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $events = Event::with('kategori')
            ->withCount('peserta')
            // cari di judul ATAU lokasi
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($sub) use ($request) {
                    $sub->where('judul', 'like', '%' . $request->q . '%')
                        ->orWhere('lokasi', 'like', '%' . $request->q . '%');
                });
            })
            ->latest('tanggal_mulai')
            ->paginate(8)
            ->withQueryString();

        return view('admin.event.index', compact('events'));
    }

    public function show(Event $event)
    {
        $event->load('kategori')->loadCount('peserta');

        // orderByPivot: urutkan berdasarkan kolom di tabel pivot "pendaftaran"
        $peserta = $event->peserta()
            ->orderByPivot('created_at', 'desc')
            ->paginate(10);

        return view('admin.event.show', compact('event', 'peserta'));
    }


    public function create()
    {
        $event    = new Event();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.event.create', compact('event', 'kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('poster')) {
            // simpan ke storage/app/public/posters, hasilnya "posters/namafile.jpg"
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function edit(Event $event)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.event.edit', compact('event', 'kategori'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $this->validasi($request, $event);

        if ($request->hasFile('poster')) {
            $this->hapusPoster($event);   // buang poster lama supaya tidak menumpuk
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.event.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    public function destroy(Event $event)
    {
        $judul = $event->judul;

        $this->hapusPoster($event);
        $event->delete();   // data pendaftaran ikut terhapus (cascadeOnDelete)

        return redirect()->route('admin.event.index')
            ->with('success', 'Event "' . $judul . '" berhasil dihapus.');
    }

    /**
     * Hapus file poster dari storage, hanya jika hasil upload.
     * Gambar dari seeder (course/1.png) tidak boleh dihapus.
     */
    private function hapusPoster(Event $event): void
    {
        if ($event->poster && str_starts_with($event->poster, 'posters/')) {
            Storage::disk('public')->delete($event->poster);
        }
    }

    /**
     * Validasi untuk store() dan update().
     */
    private function validasi(Request $request, ?Event $event = null): array
    {
        $sudahDaftar = $event ? $event->peserta()->count() : 0;

        $rules = [
            'kategori_id'   => ['required', 'exists:kategori,id'],
            'judul'         => ['required', 'string', 'max:150'],
            'deskripsi'     => ['required', 'string'],
            'lokasi'        => ['required', 'string', 'max:150'],
            'tanggal_mulai' => ['required', 'date'],
            'batas_daftar'  => ['required', 'date', 'before_or_equal:tanggal_mulai'],
            // kuota tidak boleh lebih kecil dari jumlah yang sudah mendaftar
            'kuota'         => ['required', 'integer', 'min:' . max(1, $sudahDaftar)],
            // poster wajib saat tambah, boleh dikosongkan saat ubah
            'poster'        => [$event ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        // event baru tidak boleh dijadwalkan di masa lalu
        if (!$event) {
            $rules['tanggal_mulai'][] = 'after:now';
        }

        $messages = [
            'required'              => ':attribute wajib diisi.',
            'exists'                => ':attribute tidak valid.',
            'max'                   => ':attribute terlalu panjang atau terlalu besar (maks :max).',
            'integer'               => ':attribute harus berupa angka.',
            'date'                  => ':attribute harus berupa tanggal yang valid.',
            'image'                 => ':attribute harus berupa gambar.',
            'mimes'                 => ':attribute harus berformat JPG, PNG, atau WEBP.',
            'after'                 => ':attribute harus di masa depan.',
            'before_or_equal'       => 'Batas daftar tidak boleh melewati tanggal mulai event.',
            'kuota.min'             => 'Kuota minimal ' . max(1, $sudahDaftar) . ($sudahDaftar ? ' (sudah ada ' . $sudahDaftar . ' pendaftar).' : '.'),
        ];

        $attributes = [
            'kategori_id'   => 'Kategori',
            'judul'         => 'Judul',
            'deskripsi'     => 'Deskripsi',
            'lokasi'        => 'Lokasi',
            'tanggal_mulai' => 'Tanggal mulai',
            'batas_daftar'  => 'Batas daftar',
            'kuota'         => 'Kuota',
            'poster'        => 'Poster',
        ];

        // 'poster' tidak ikut diambil di sini, ditangani terpisah lewat $request->file()
        $validated = $request->validate($rules, $messages, $attributes);
        unset($validated['poster']);

        return $validated;
    }
}