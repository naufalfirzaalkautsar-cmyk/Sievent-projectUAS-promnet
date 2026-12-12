@extends('layout.user')

@section('title', 'SiEvent')

@push('styles')
<style>
    .poster-grid { padding: 60px 0; }
    .poster-card {
        display: block;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, .12);
    }
    .poster-card img {
        width: 100%;
        aspect-ratio: 4 / 5;
        object-fit: cover;
        display: block;
        transition: transform .3s;
    }
    .poster-card:hover img { transform: scale(1.05); }
</style>
@endpush

@section('content')
    <section class="poster-grid">
        <div class="container">
            <div class="row g-4">
                @forelse ($events as $item)
                    <div class="col-6 col-md-4 col-lg-3">
                        {{-- Link ke detail; tamu otomatis dibawa ke login oleh middleware auth --}}
                        <a href="{{ route('user.event.show', $item) }}" class="poster-card">
                            <img src="{{ $item->posterUrl() }}" alt="Poster event">
                        </a>
                    </div>
                @empty
                    <p class="text-center">Belum ada event.</p>
                @endforelse
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </section>
@endsection