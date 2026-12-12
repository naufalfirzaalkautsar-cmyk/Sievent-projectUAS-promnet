@extends('layout.user')

@section('title', 'Daftar Event')

@section('content')
    <section style="padding: 60px 0;">
        <div class="container">
            <h2 class="mb-4 text-start">Daftar Event</h2>

            {{-- Form pencarian dan filter (method GET, hasilnya ada di alamat URL) --}}
            <form method="GET" action="{{ route('user.event.index') }}" class="row g-2 mb-4">
                <div class="col-md-6">
                    <input type="text" name="q" value="{{ request('q') }}"
                           class="form-control" placeholder="Cari judul event...">
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select">
                        <option value="">Semua kategori</option>
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" {{ request('kategori') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>

            <div class="row g-4">
                @forelse ($events as $item)
                    @php $sisa = $item->kuota - $item->peserta_count; @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $item->posterUrl() }}" class="card-img-top" alt="{{ $item->judul }}"
                                 style="aspect-ratio: 4 / 5; object-fit: cover;">
                            <div class="card-body text-start d-flex flex-column">
                                <span class="badge bg-primary align-self-start mb-2">
                                    {{ $item->kategori->nama_kategori }}
                                </span>
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="small text-muted mb-1">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $item->tanggal_mulai->translatedFormat('d F Y, H:i') }}
                                </p>
                                <p class="small text-muted mb-1">
                                    <i class="fa-solid fa-location-dot"></i> {{ $item->lokasi }}
                                </p>
                                <p class="small mb-3">
                                    @if ($sisa <= 0)
                                        <span class="badge bg-danger">Kuota penuh</span>
                                    @else
                                        Sisa kuota: <strong>{{ $sisa }}</strong> dari {{ $item->kuota }}
                                    @endif
                                </p>
                                <a href="{{ route('user.event.show', $item) }}"
                                   class="btn btn-outline-primary mt-auto">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Tidak ada event yang cocok dengan pencarianmu.</p>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </section>
@endsection