@php $roles = ['komandan_wakil'=>'Komandan & Wakil','operasional'=>'Bidang Operasional','sekretaris'=>'Sekretaris','bendahara'=>'Bendahara','kegiatan'=>'Bidang Kegiatan','logistik'=>'Bidang Logistik']; @endphp
<div class="mb-3">
    <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user?->name) }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user?->username) }}" required>
    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Email</label>
    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user?->email) }}">
    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }} <span class="text-danger">*</span></label>
    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $user ? '' : 'required' }}>
    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" class="form-control">
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
        @foreach($roles as $v=>$l)
        <option value="{{ $v }}" {{ old('role', $user?->role) === $v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3 form-check">
    <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1"
        {{ old('is_active', $user?->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Akun Aktif</label>
</div>
