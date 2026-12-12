@extends('layout.admin')

@section('title', 'Pendaftaran')
@section('subtitle', 'Seluruh data pendaftaran mahasiswa ke event')

@section('content')
  {{-- Pencarian dan filter (method GET) --}}
  <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="row g-2 mb-3">
    <div class="col-md-5">
      <input type="text" name="q" value="{{ request('q') }}"
             class="form-control" placeholder="Cari nama, email, NIM, atau judul event...">
    </div>
    <div class="col-md-4">
      <select name="event" class="form-select">
        <option value="">Semua event</option>
        @foreach ($events as $e)
          <option value="{{ $e->id }}" {{ request('event') == $e->id ? 'selected' : '' }}>
            {{ $e->judul }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn-custom btn-custom-primary">
        <i class="bi bi-search"></i> Cari
      </button>
      @if (request('q') || request('event'))
        <a href="{{ route('admin.pendaftaran.index') }}" class="btn-custom btn-custom-secondary">Reset</a>
      @endif
    </div>
  </form>

  <p class="text-start mb-2">Total: <strong>{{ $pendaftaran->total() }}</strong> pendaftaran</p>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Waktu Daftar</th>
            <th>Mahasiswa</th>
            <th>NIM</th>
            <th>Event</th>
            <th>Kategori</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pendaftaran as $item)
            <tr>
              <td>{{ $pendaftaran->firstItem() + $loop->index }}</td>
              <td>{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</td>
              <td class="table-product-name">
                {{ $item->user->name }}
                <div class="small text-muted">{{ $item->user->email }}</div>
              </td>
              <td>{{ $item->user->nim ?? '-' }}</td>
              <td>{{ $item->event->judul }}</td>
              <td>{{ $item->event->kategori->nama_kategori }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">Tidak ada data pendaftaran.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $pendaftaran->links() }}
  </div>
@endsection