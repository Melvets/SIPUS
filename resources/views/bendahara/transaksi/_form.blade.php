<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $transaksiDana?->tanggal?->format('Y-m-d') ?? date('Y-m-d')) }}" required>
        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            <option value="masuk" {{ old('jenis', $transaksiDana?->jenis)==='masuk' ? 'selected' : '' }}>Dana Masuk</option>
            <option value="keluar" {{ old('jenis', $transaksiDana?->jenis)==='keluar' ? 'selected' : '' }}>Dana Keluar</option>
        </select>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan', $transaksiDana?->keterangan) }}" required>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Jumlah (Rp) <span class="text-danger">*</span></label>
        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $transaksiDana?->jumlah) }}" min="0" step="1000" required>
        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Kategori</label>
        <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $transaksiDana?->kategori) }}" placeholder="Operasional, Kegiatan, dll.">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Kegiatan Terkait</label>
        <select name="kegiatan_id" class="form-select">
            <option value="">-- Tidak ada --</option>
            @foreach($kegiatan as $k)
            <option value="{{ $k->id }}" {{ old('kegiatan_id', $transaksiDana?->kegiatan_id)==$k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Bukti Nota</label>
        <input type="file" name="bukti_nota" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        @if($transaksiDana?->bukti_nota)
        <div class="mt-1 small"><a href="{{ Storage::url($transaksiDana->bukti_nota) }}" target="_blank"><i class="bi bi-paperclip text-danger"></i> Lihat nota saat ini</a></div>
        @endif
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Catatan</label>
        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $transaksiDana?->catatan) }}</textarea>
    </div>
</div>
