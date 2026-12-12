@extends('layout.admin')

@section('title', 'Event')
@section('subtitle', 'Kelola seluruh event kampus')

@section('content')
  @include('admin._alert')

  <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    {{-- Form pencarian (method GET) --}}
    <form method="GET" action="{{ route('admin.event.index') }}" class="d-flex gap-2">
      <input type="text" name="q" value="{{ request('q') }}"
             class="form-control" placeholder="Cari judul atau lokasi...">
      <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
      </button>
      @if (request('q'))
        <a href="{{ route('admin.event.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
      @endif
    </form>

    <a href="{{ route('admin.event.create') }}" class="btn-custom btn-custom-primary">
      <i class="bi bi-plus-lg"></i> Tambah Event
    </a>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Poster</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Tanggal</th>
            <th>Peserta</th>
            <th class="text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($events as $item)
            <tr>
              <td>{{ $events->firstItem() + $loop->index }}</td>
              <td>
                <img src="{{ $item->posterUrl() }}" alt="{{ $item->judul }}"
                     style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
              </td>
              <td class="table-product-name">{{ $item->judul }}</td>
              <td>{{ $item->kategori->nama_kategori }}</td>
              <td>{{ $item->tanggal_mulai->translatedFormat('d M Y, H:i') }}</td>
              <td>
                {{ $item->peserta_count }} / {{ $item->kuota }}
                @if ($item->peserta_count >= $item->kuota)
                  <span class="badge bg-danger">Penuh</span>
                @endif
              </td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  <a href="{{ route('admin.event.show', $item) }}"
                     class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="bi bi-people"></i> Peserta
                  </a>
                  <a href="{{ route('admin.event.edit', $item) }}"
                     class="btn-custom btn-custom-warning btn-custom-sm">
                    <i class="bi bi-pencil"></i> Edit
                  </a>
                  <form action="{{ route('admin.event.destroy', $item) }}" method="POST"
                        onsubmit="return confirm('Hapus event ini beserta data pendaftarnya?')">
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
              <td colspan="7" class="text-center">
                {{ request('q') ? 'Tidak ada event yang cocok dengan pencarian.' : 'Belum ada event.' }}
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $events->links() }}
  </div>
@endsection