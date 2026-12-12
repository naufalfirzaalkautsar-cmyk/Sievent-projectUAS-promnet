@extends ('layout.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang di halaman dashboard admin')

@section('content')
    <div class="row g-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Total Event</h6>
                        <h3 class="card-value">{{ $totalEvent }}</h3>
                    </div>
                    <i class="bi bi-calendar-event card-icon text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Event Mendatang</h6>
                        <h3 class="card-value">{{ $eventMendatang }}</h3>
                    </div>
                    <i class="bi bi-clock card-icon text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Total Pendaftar</h6>
                        <h3 class="card-value">{{ $totalPendaftar }}</h3>
                    </div>
                    <i class="bi bi-people card-icon text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card card-custom card-hover-shadow h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="card-title">Total Kategori</h6>
                        <h3 class="card-value">{{ $totalKategori }}</h3>
                    </div>
                    <i class="bi bi-tags card-icon text-info"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="table-card-custom">
                <div class="p-3 text-start d-flex justify-content-between">
                    <strong>Event Terdekat</strong>
                    <a href="{{ route('admin.event.index') }}">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Event</th>
                                <th>Tanggal</th>
                                <th>Peserta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($eventTerdekat as $e)
                                <tr>
                                    <td class="table-product-name">
                                        <a href="{{ route('admin.event.show', $e) }}">{{ $e->judul }}</a>
                                    </td>
                                    <td>{{ $e->tanggal_mulai->translatedFormat('d M Y') }}</td>
                                    <td>{{ $e->peserta_count }} / {{ $e->kuota }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada event mendatang.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="table-card-custom">
                <div class="p-3 text-start d-flex justify-content-between">
                    <strong>Pendaftaran Terbaru</strong>
                    <a href="{{ route('admin.pendaftaran.index') }}">Lihat semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>Mahasiswa</th>
                                <th>Event</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftaranTerbaru as $p)
                                <tr>
                                    <td class="table-product-name">{{ $p->user->name }}</td>
                                    <td>{{ $p->event->judul }}</td>
                                    <td>{{ $p->created_at?->translatedFormat('d M, H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada pendaftaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection