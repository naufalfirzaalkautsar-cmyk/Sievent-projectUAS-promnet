@extends('layout.user')

@section('title', $event->judul)

@section('content')
    @php
        $sisa    = $event->kuota - $event->peserta_count;
        $ditutup = now()->greaterThan($event->batas_daftar);
    @endphp

    <section style="padding: 60px 0;">
        <div class="container">
            <a href="{{ route('user.event.index') }}" class="d-inline-block mb-4">
                &larr; Kembali ke daftar event
            </a>

            @include('user._alert')

            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ $event->posterUrl() }}" alt="Poster {{ $event->judul }}"
                         class="img-fluid w-100 rounded shadow-sm">
                </div>

                <div class="col-md-7 text-start">
                    <span class="badge bg-primary mb-2">{{ $event->kategori->nama_kategori }}</span>
                    <h2>{{ $event->judul }}</h2>

                    <ul class="list-unstyled my-3">
                        <li class="mb-2">
                            <i class="fa-regular fa-calendar"></i>
                            <strong>Mulai:</strong> {{ $event->tanggal_mulai->translatedFormat('l, d F Y, H:i') }}
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-location-dot"></i>
                            <strong>Lokasi:</strong> {{ $event->lokasi }}
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-hourglass-half"></i>
                            <strong>Batas daftar:</strong> {{ $event->batas_daftar->translatedFormat('d F Y, H:i') }}
                        </li>
                        <li class="mb-2">
                            <i class="fa-solid fa-users"></i>
                            <strong>Kuota:</strong> {{ $event->peserta_count }} terdaftar dari {{ $event->kuota }}
                            (sisa {{ max($sisa, 0) }})
                        </li>
                    </ul>

                    {{-- Status pendaftaran --}}
                    @if ($sudahDaftar)
                        <span class="badge bg-success fs-6">Kamu sudah terdaftar</span>
                    @elseif ($sisa <= 0)
                        <span class="badge bg-danger fs-6">Kuota penuh</span>
                    @elseif ($ditutup)
                        <span class="badge bg-secondary fs-6">Pendaftaran ditutup</span>
                    @else
                        <span class="badge bg-success fs-6">Pendaftaran dibuka</span>
                    @endif

                    {{-- Tombol aksi: hanya untuk mahasiswa, admin tidak ikut mendaftar --}}
                    @if (! Auth::user()->isAdmin())
                        <div class="mt-3">
                            @if ($sudahDaftar)
                                @if ($event->tanggal_mulai->isFuture())
                                    <form action="{{ route('user.event.batal', $event) }}" method="POST"
                                          onsubmit="return confirm('Batalkan pendaftaran event ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger">Batalkan Pendaftaran</button>
                                    </form>
                                @endif
                            @elseif ($sisa > 0 && ! $ditutup)
                                <form action="{{ route('user.event.daftar', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-lg">Daftar Sekarang</button>
                                </form>
                            @endif
                        </div>
                    @endif

                    <h5 class="mt-4">Deskripsi</h5>
                    <p>{!! nl2br(e($event->deskripsi)) !!}</p>
                </div>
            </div>
        </div>
    </section>
@endsection