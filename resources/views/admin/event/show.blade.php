@extends('layout.admin')

@section('title', 'Peserta Event')
@section('subtitle', $event->judul)

@section('content')
  <div class="d-flex gap-2 mb-3">
    <a href="{{ route('admin.event.index') }}" class="btn-custom btn-custom-secondary">
      <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <a href="{{ route('admin.event.edit', $event) }}" class="btn-custom btn-custom-warning">
      <i class="bi bi-pencil"></i> Edit Event
    </a>
  </div>

  {{-- Ringkasan event --}}
  <div class="table-card-custom mb-4 p-3 text-start">
    <div class="row g-3">
      <div class="col-md-3">
        <small class="text-muted">Kategori</small>
        <div><strong>{{ $event->kategori->nama_kategori }}</strong></div>
      </div>
      <div class="col-md-3">
        <small class="text-muted">Mulai</small>
        <div><strong>{{ $event->tanggal_mulai->translatedFormat('d M Y, H:i') }}</strong></div>
      </div>
      <div class="col-md-3">
        <small class="text-muted">Lokasi</small>
        <div><strong>{{ $event->lokasi }}</strong></div>
      </div>
      <div class="col-md-3">
        <small class="text-muted">Terisi</small>
        <div><strong>{{ $event->peserta_count }} / {{ $event->kuota }}</strong></div>
      </div>
    </div>
  </div>

  <div class="table-card-custom">
    <div class="table-responsive">
      <table class="table-custom">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>NIM</th>
            <th>Waktu Daftar</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($peserta as $p)
            <tr>
              <td>{{ $peserta->firstItem() + $loop->index }}</td>
              <td class="table-product-name">{{ $p->name }}</td>
              <td>{{ $p->email }}</td>
              <td>{{ $p->nim ?? '-' }}</td>
              <td>{{ $p->pivot->created_at?->translatedFormat('d M Y, H:i') }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center">Belum ada peserta yang mendaftar.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="mt-3">
    {{ $peserta->links() }}
  </div>
@endsection