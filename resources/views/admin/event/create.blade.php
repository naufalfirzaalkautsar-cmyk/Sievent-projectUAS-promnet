@extends('layout.admin')

@section('title', 'Tambah Event')
@section('subtitle', 'Isi formulir berikut untuk menambah event kampus')

@section('content')
  <div class="text-start">
    {{-- enctype wajib ada, kalau tidak file tidak ikut terkirim --}}
    <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      @include('admin.event._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan
        </button>
        <a href="{{ route('admin.event.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection