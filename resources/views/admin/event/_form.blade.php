<div class="row g-3 mb-4">

    <div class="col-md-8">
        <label for="judul" class="form-label">Judul Event</label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $event->judul) }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label for="kategori_id" class="form-label">Kategori</label>
        <select id="kategori_id" name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id }}"
                    {{ old('kategori_id', $event->kategori_id) == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="4"
                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $event->deskripsi) }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="lokasi" class="form-label">Lokasi</label>
        <input type="text" id="lokasi" name="lokasi"
               value="{{ old('lokasi', $event->lokasi) }}"
               class="form-control @error('lokasi') is-invalid @enderror">
        @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="kuota" class="form-label">Kuota Peserta</label>
        <input type="number" id="kuota" name="kuota" min="1"
               value="{{ old('kuota', $event->kuota) }}"
               class="form-control @error('kuota') is-invalid @enderror">
        @error('kuota') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_mulai" class="form-label">Tanggal &amp; Jam Mulai</label>
        <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai"
               value="{{ old('tanggal_mulai', $event->tanggal_mulai?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('tanggal_mulai') is-invalid @enderror">
        @error('tanggal_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="batas_daftar" class="form-label">Batas Pendaftaran</label>
        <input type="datetime-local" id="batas_daftar" name="batas_daftar"
               value="{{ old('batas_daftar', $event->batas_daftar?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('batas_daftar') is-invalid @enderror">
        @error('batas_daftar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="poster" class="form-label">Poster</label>

        {{-- Saat edit, tampilkan poster yang sedang dipakai --}}
        @if ($event->exists)
            <div class="mb-2">
                <img src="{{ $event->posterUrl() }}" alt="Poster saat ini"
                     style="height:120px; border-radius:8px;">
                <div class="form-text">Kosongkan jika tidak ingin mengganti poster.</div>
            </div>
        @endif

        <input type="file" id="poster" name="poster" accept="image/*"
               class="form-control @error('poster') is-invalid @enderror">
        @error('poster') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
    </div>

</div>