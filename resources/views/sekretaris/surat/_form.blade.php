<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nomor Surat <span class="text-danger">*</span></label>
        <input type="text" name="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old('nomor_surat', $surat?->nomor_surat) }}" required>
        @error('nomor_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal Surat <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_surat" class="form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old('tanggal_surat', $surat?->tanggal_surat?->format('Y-m-d')) }}" required>
        @error('tanggal_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Perihal <span class="text-danger">*</span></label>
        <input type="text" name="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal', $surat?->perihal) }}" required>
        @error('perihal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            <option value="masuk" {{ old('jenis', $surat?->jenis)==='masuk' ? 'selected' : '' }}>Surat Masuk</option>
            <option value="keluar" {{ old('jenis', $surat?->jenis)==='keluar' ? 'selected' : '' }}>Surat Keluar</option>
        </select>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Pengirim</label>
        <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim', $surat?->pengirim) }}" placeholder="Untuk surat masuk">
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Tujuan</label>
        <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $surat?->tujuan) }}" placeholder="Untuk surat keluar">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Unggah Berkas PDF</label>
        <input type="file" name="berkas" class="form-control" accept=".pdf">
        @if($surat?->berkas)
        <div class="mt-1 small"><a href="{{ Storage::url($surat->berkas) }}" target="_blank"><i class="bi bi-file-pdf text-danger"></i> Lihat berkas saat ini</a></div>
        @endif
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $surat?->keterangan) }}</textarea>
    </div>
</div>
