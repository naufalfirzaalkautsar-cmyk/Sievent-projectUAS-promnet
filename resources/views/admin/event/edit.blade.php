@extends('layout.admin')

@section('title', 'Ubah Event')
@section('subtitle', 'Perbarui data event yang dipilih')

@section('content')
  <div class="text-start">
    <form action="{{ route('admin.event.update', $event) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      @include('admin.event._form')

      <div class="d-flex gap-2">
        <button type="submit" class="btn-custom btn-custom-primary">
          <i class="bi bi-check-lg"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.event.index') }}" class="btn-custom btn-custom-secondary">Batal</a>
      </div>
    </form>
  </div>
@endsection