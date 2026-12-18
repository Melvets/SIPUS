<div class="row g-3">
    <div class="col-12">
        <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
        <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach($anggota as $a)
            <option value="{{ $a->id }}" {{ old('anggota_id', $pelatihan?->anggota_id)==$a->id ? 'selected' : '' }}>{{ $a->nama }} ({{ $a->nim }})</option>
            @endforeach
        </select>
        @error('anggota_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nama Pelatihan <span class="text-danger">*</span></label>
        <input type="text" name="nama_pelatihan" class="form-control @error('nama_pelatihan') is-invalid @enderror" value="{{ old('nama_pelatihan', $pelatihan?->nama_pelatihan) }}" required>
        @error('nama_pelatihan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
        <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
            @foreach(['diklap'=>'Diklap','diklat'=>'Diklat','spesialisasi'=>'Spesialisasi','lainnya'=>'Lainnya'] as $v=>$l)
            <option value="{{ $v }}" {{ old('jenis', $pelatihan?->jenis)===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" value="{{ old('tanggal_mulai', $pelatihan?->tanggal_mulai?->format('Y-m-d')) }}" required>
        @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $pelatihan?->tanggal_selesai?->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Penyelenggara</label>
        <input type="text" name="penyelenggara" class="form-control" value="{{ old('penyelenggara', $pelatihan?->penyelenggara) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Lokasi</label>
        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $pelatihan?->lokasi) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Sertifikat (PDF/Gambar)</label>
        <input type="file" name="sertifikat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $pelatihan?->keterangan) }}</textarea>
    </div>
</div>
