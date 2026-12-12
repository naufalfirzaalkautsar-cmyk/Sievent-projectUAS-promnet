<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::withCount('event')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where('nama_kategori', 'like', '%' . $request->q . '%');
            })
            ->orderBy('nama_kategori')
            ->paginate(5)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        $kategori = new Kategori();

        return view('admin.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Kategori::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $this->validasi($request, $kategori);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        // Pengaman: kategori yang masih punya event tidak boleh dihapus,
        // karena event-nya akan ikut terhapus (cascadeOnDelete).
        if ($kategori->event()->exists()) {
            return redirect()->route('admin.kategori.index')
                ->with('error', 'Kategori "' . $kategori->nama_kategori . '" masih memiliki event, jadi tidak bisa dihapus.');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk store() dan update().
     * Saat update, nama boleh sama dengan miliknya sendiri (ignore).
     */
    private function validasi(Request $request, ?Kategori $kategori = null): array
    {
        return $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama_kategori')->ignore($kategori?->id),
            ],
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'unique'   => ':attribute sudah ada.',
        ], [
            'nama_kategori' => 'Nama kategori',
        ]);
    }
}