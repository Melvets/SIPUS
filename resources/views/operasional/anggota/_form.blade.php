<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
        <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" value="{{ old('nim', $anggota?->nim) }}" required>
        @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $anggota?->nama) }}" required>
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
            <option value="L" {{ old('jenis_kelamin', $anggota?->jenis_kelamin)==='L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ old('jenis_kelamin', $anggota?->jenis_kelamin)==='P' ? 'selected' : '' }}>Perempuan</option>
        </select>
        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Angkatan <span class="text-danger">*</span></label>
        <input type="text" name="angkatan" class="form-control @error('angkatan') is-invalid @enderror" value="{{ old('angkatan', $anggota?->angkatan) }}" placeholder="2023" required>
        @error('angkatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            <option value="aktif" {{ old('status', $anggota?->status)==='aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak_aktif" {{ old('status', $anggota?->status)==='tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            <option value="pengurus" {{ old('status', $anggota?->status)==='pengurus' ? 'selected' : '' }}>Pengurus</option>
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">No. HP</label>
        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $anggota?->no_hp) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $anggota?->email) }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Alamat</label>
        <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $anggota?->alamat) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Jabatan (jika pengurus)</label>
        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $anggota?->jabatan) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">Foto</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
        @if($anggota?->foto)
        <div class="mt-2"><img src="{{ Storage::url($anggota->foto) }}" height="60" class="rounded"></div>
        @endif
    </div>
</div>
