<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
        <input type="text" name="kode_barang" class="form-control @error('kode_barang') is-invalid @enderror" value="{{ old('kode_barang', $barangAset?->kode_barang) }}" required>
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
        <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" value="{{ old('nama_barang', $barangAset?->nama_barang) }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $barangAset?->kategori) }}" placeholder="Medis, Perlengkapan, dll.">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
        <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $barangAset?->stok ?? 0) }}" min="0" required>
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
        <input type="text" name="satuan" class="form-control" value="{{ old('satuan', $barangAset?->satuan ?? 'buah') }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
        <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
            @foreach(['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat','tidak_layak'=>'Tidak Layak'] as $v=>$l)
            <option value="{{ $v }}" {{ old('kondisi', $barangAset?->kondisi)===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
        <input type="text" name="lokasi_penyimpanan" class="form-control" value="{{ old('lokasi_penyimpanan', $barangAset?->lokasi_penyimpanan) }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $barangAset?->keterangan) }}</textarea>
    </div>
</div>
