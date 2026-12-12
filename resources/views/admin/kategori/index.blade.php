@extends('layout.admin')

@section('title', 'Kategori')
@section('subtitle', 'Kategori untuk mengelompokkan event kampus')

@section('content')
  @include('admin._alert')

    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" action="{{ route('admin.kategori.index') }}" class="d-flex gap-2">
      <input type="text" name="q" value="{{ request('q') }}"
             class="form-control" placeholder="Cari kategori...">
      <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
      </button>
      @if (request('q'))
        <a href="{{ route('admin.kategori.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
      @endif
    </form>

    <a href="{{ route('admin.kategori.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Jumlah Event</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($kategori as $item)
            <tr>
              {{-- firstItem() agar nomor lanjut di halaman 2, 3, dst --}}
              <td>{{ $kategori->firstItem() + $loop->index }}</td>
              <td class="table-product-name">{{ $item->nama_kategori }}</td>
              <td>{{ $item->event_count }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.kategori.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada kategori.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Tombol halaman (1, 2, 3, ...) --}}
  <div class="mt-3">
    {{ $kategori->links() }}
  </div>
@endsection