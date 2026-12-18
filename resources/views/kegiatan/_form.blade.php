<div class="row g-3">
    <div class="col-12">
        <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
        <input type="text" name="nama_kegiatan" class="form-control @error('nama_kegiatan') is-invalid @enderror" value="{{ old('nama_kegiatan', $kegiatan?->nama_kegiatan) }}" required>
        @error('nama_kegiatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $kegiatan?->tanggal_mulai?->format('Y-m-d')) }}" required>
        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $kegiatan?->tanggal_selesai?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $kegiatan?->lokasi) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            <option value="internal" {{ old('jenis', $kegiatan?->jenis)==='internal' ? 'selected' : '' }}>Internal</option>
            <option value="eksternal" {{ old('jenis', $kegiatan?->jenis)==='eksternal' ? 'selected' : '' }}>Eksternal</option>
        </select>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $kegiatan?->deskripsi) }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Catatan</label>
        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $kegiatan?->catatan) }}</textarea>
    </div>
</div>
