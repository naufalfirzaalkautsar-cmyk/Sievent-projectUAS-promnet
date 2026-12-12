@extends('layout.user')

@section('title', 'Event Saya')

@section('content')
    <section style="padding: 60px 0;">
        <div class="container">
            <h2 class="mb-4 text-start">Event Saya</h2>

            <div class="row g-4">
                @forelse ($events as $item)
                    @php $sudahLewat = $item->tanggal_mulai->isPast(); @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm">
                            <img src="{{ $item->posterUrl() }}" class="card-img-top" alt="{{ $item->judul }}"
                                 style="aspect-ratio: 4 / 5; object-fit: cover;">
                            <div class="card-body text-start d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-primary">{{ $item->kategori->nama_kategori }}</span>
                                    @if ($sudahLewat)
                                        <span class="badge bg-secondary">Sudah selesai</span>
                                    @else
                                        <span class="badge bg-success">Akan datang</span>
                                    @endif
                                </div>
                                <h5 class="card-title">{{ $item->judul }}</h5>
                                <p class="small text-muted mb-1">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ $item->tanggal_mulai->translatedFormat('d F Y, H:i') }}
                                </p>
                                <p class="small text-muted mb-1">
                                    <i class="fa-solid fa-location-dot"></i> {{ $item->lokasi }}
                                </p>
                                {{-- pivot = data dari tabel penghubung "pendaftaran" --}}
                                <p class="small text-muted mb-3">
                                    Terdaftar pada {{ $item->pivot->created_at?->translatedFormat('d M Y, H:i') }}
                                </p>
                                <a href="{{ route('user.event.show', $item) }}"
                                   class="btn btn-outline-primary mt-auto">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Kamu belum mendaftar di event apa pun.</p>
                        <a href="{{ route('user.event.index') }}" class="btn btn-primary">Lihat Daftar Event</a>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </section>
@endsection