@extends('layouts.auth')

@section('title', 'Registrasi Akun')

@section('content')
<div class="auth-grid grid grid-cols-1 lg:grid-cols-12">

  {{-- ============================================================
       LEFT: Slideshow background panel (desktop only)
       ============================================================ --}}
  <aside class="hidden lg:block lg:col-span-5 relative overflow-hidden">

    {{-- Slideshow images — stacked, faded in/out via JS --}}
    <div id="reg-slides" class="absolute inset-0">
      <img src="{{ asset('images/dokumentasi/pick1.jpg') }}"
           class="reg-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:1" alt="">
      <img src="{{ asset('images/dokumentasi/pick2.png') }}"
           class="reg-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
      <img src="{{ asset('images/dokumentasi/pick3.png') }}"
           class="reg-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
    </div>

    {{-- Red overlay at 50 % opacity blended over the image --}}
    <div class="absolute inset-0" style="background-color: rgba(185,28,28,0.50);"></div>

    {{-- Content on top --}}
    <div class="relative z-10 h-full flex flex-col p-10 lg:p-12 gap-6">

      {{-- Back link --}}
      <a href="{{ route('public.index') }}" class="inline-flex items-center gap-2 text-white hover:opacity-90 self-start">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
        <span class="font-label text-label-lg">Kembali ke Halaman Publik</span>
      </a>

      {{-- Brand mark --}}
      <div class="flex items-center gap-3">
        <img src="{{ asset('images/logo-pmi.jpg') }}" alt="Logo PMI" class="w-16 h-16 object-contain rounded-md shrink-0">
        <div>
          <p class="font-headline text-headline-sm text-white">KSR PMI Unit USM</p>
          <p class="font-body text-body-sm text-white opacity-90">Pendaftaran Akun Pengurus</p>
        </div>
      </div>

      {{-- Headline --}}
      <h1 class="font-headline text-headline-lg text-white text-balance">
        Registrasi Akun Sistem Kepengurusan
      </h1>

      {{-- Subheading --}}
      <p class="font-body text-body-md text-white opacity-90 max-w-prose">
        Lengkapi data kepengurusan KSR PMI Unit Universitas Semarang untuk mengajukan pembuatan akun SIPUS.
      </p>

    </div>
  </aside>

  {{-- ============================================================
       RIGHT: Register Card
       ============================================================ --}}
  <main class="lg:col-span-7 flex flex-col items-center justify-center p-4 sm:p-10 lg:p-12">

    {{-- Mobile header panel (shown only on < lg) --}}
    <div class="w-full max-w-lg lg:hidden mb-4 rounded-lg overflow-hidden relative">

      {{-- Slideshow images mobile --}}
      <img src="{{ asset('images/dokumentasi/pick1.jpg') }}"
           class="mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:1" alt="">
      <img src="{{ asset('images/dokumentasi/pick2.png') }}"
           class="mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
      <img src="{{ asset('images/dokumentasi/pick3.png') }}"
           class="mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
      <div class="absolute inset-0" style="background-color: rgba(185,28,28,0.75);"></div>

      <div class="relative z-10 p-5 flex flex-col gap-4">

        {{-- Back link --}}
        <a href="{{ route('public.index') }}" class="inline-flex items-center gap-1.5 text-white hover:opacity-90 self-start">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_back</span>
          <span class="font-label text-label-md">Kembali ke Beranda</span>
        </a>

        {{-- Brand mark --}}
        <div class="flex items-center gap-3">
          <img src="{{ asset('images/logo-pmi.jpg') }}" alt="Logo PMI" class="w-12 h-12 object-contain rounded-md shrink-0">
          <div>
            <p class="font-headline text-headline-sm text-white">KSR PMI Unit USM</p>
            <p class="font-body text-body-sm text-white opacity-90">Pendaftaran Akun Pengurus</p>
          </div>
        </div>

        {{-- Headline --}}
        <h1 class="font-headline text-headline-sm text-white">
          Registrasi Akun Sistem Kepengurusan
        </h1>

        {{-- Subheading --}}
        <p class="font-body text-body-sm text-white opacity-90">
          Lengkapi data keanggotaan KSR PMI Unit Universitas Semarang untuk mengajukan pembuatan akun akses sistem.
        </p>

        {{-- Activation flow steps --}}
        <div class="bg-black/20 rounded-md p-4 flex flex-col gap-2.5">
          <p class="font-label text-label-md text-white">Alur Aktivasi Akun Baru:</p>
          <ol class="flex flex-col gap-2">
            <li class="flex items-start gap-2 text-white">
              <span class="font-mono text-mono-md opacity-90 shrink-0">01</span>
              <span class="font-body text-body-sm">Isi nama lengkap, NIM, email aktif, serta pilih peran bidang yang diajukan.</span>
            </li>
            <li class="flex items-start gap-2 text-white">
              <span class="font-mono text-mono-md opacity-90 shrink-0">02</span>
              <span class="font-body text-body-sm">Sistem mencatat status awal akun sebagai <em>menunggu_persetujuan</em>.</span>
            </li>
            <li class="flex items-start gap-2 text-white">
              <span class="font-mono text-mono-md opacity-90 shrink-0">03</span>
              <span class="font-body text-body-sm">Komandan atau Wakil Komandan memvalidasi akun sebelum Anda dapat masuk ke dasbor.</span>
            </li>
          </ol>
        </div>

      </div>
    </div>

    <div class="auth-card w-full max-w-lg p-6 sm:p-8 flex flex-col gap-6">

      {{-- Card heading --}}
      <div class="flex flex-col gap-1.5">
          <h2 class="font-headline text-headline-lg font-bold text-light-primary">Daftar Akun SIPUS</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">
          Daftarkan akun pengurus untuk mengakses dasbor KSR PMI Unit USM.
        </p>
      </div>

      {{-- Server-side feedback --}}
      @if ($errors->any())
        <div role="alert" class="alert-error p-4 rounded-md border flex items-start gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <div class="flex flex-col gap-0.5">
            <p class="font-label text-label-lg">Pendaftaran Gagal</p>
            @foreach ($errors->all() as $error)
              <p class="font-body text-body-sm">{{ $error }}</p>
            @endforeach
          </div>
        </div>
      @endif

      @if (session('status'))
        <div role="alert" class="alert-warning p-4 rounded-md border flex items-start gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">hourglass_top</span>
          <p class="font-body text-body-sm">{{ session('status') }}</p>
        </div>
      @endif

      {{-- Registration form --}}
      <form method="POST" action="{{ route('register') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @csrf

        {{-- Nama Lengkap --}}
        <label class="sm:col-span-2 flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Nama Lengkap</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
            <input
              type="text"
              name="name"
              value="{{ old('name') }}"
              required
              autofocus
              autocomplete="name"
              placeholder="Contoh: Muhammad Nathan Akbar"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('name') border-light-error @enderror"
            >
          </div>
        </label>

        {{-- NIM --}}
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Nomor Induk Mahasiswa (NIM)</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">badge</span>
            <input
              type="text"
              name="nim"
              value="{{ old('nim') }}"
              required
              placeholder="G.211.24.0079"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('nim') border-light-error @enderror"
            >
          </div>
        </label>

        {{-- Role --}}
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Peran / Bidang</span>
          <select
            name="role"
            class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant px-3.5 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('role') border-light-error @enderror"
          >
            <option value="sekretaris"      {{ old('role') === 'sekretaris'      ? 'selected' : '' }}>Sekretaris</option>
            <option value="bendahara"       {{ old('role') === 'bendahara'       ? 'selected' : '' }}>Bendahara</option>
            <option value="kegiatan"        {{ old('role') === 'kegiatan'        ? 'selected' : '' }}>Bidang Kegiatan</option>
            <option value="operasional"     {{ old('role') === 'operasional'     ? 'selected' : '' }}>Bidang Operasional</option>
            <option value="logistik"        {{ old('role') === 'logistik'        ? 'selected' : '' }}>Bidang Logistik</option>
            <option value="komandan_wakil"  {{ old('role') === 'komandan_wakil'  ? 'selected' : '' }}>Komandan / Wakil Komandan</option>
          </select>
        </label>

        {{-- Email --}}
        <label class="sm:col-span-2 flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Email Aktif</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
            <input
              type="email"
              name="email"
              value="{{ old('email') }}"
              required
              autocomplete="email"
              placeholder="nama@gmail.com"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('email') border-light-error @enderror"
            >
          </div>
        </label>

        {{-- Username --}}
        <label class="sm:col-span-2 flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Username</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">alternate_email</span>
            <input
              type="text"
              name="username"
              value="{{ old('username') }}"
              required
              autocomplete="username"
              placeholder="username unik Anda"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('username') border-light-error @enderror"
            >
          </div>
        </label>

        {{-- Password --}}
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Kata Sandi</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
            <input
              id="reg-pass"
              type="password"
              name="password"
              required
              minlength="8"
              autocomplete="new-password"
              placeholder="Minimal 8 karakter"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-10 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('password') border-light-error @enderror"
            >
            <button
              id="toggle-reg-pass"
              type="button"
              aria-label="Tampilkan atau sembunyikan kata sandi"
              class="auth-pass-toggle absolute right-3 text-light-on-surface-variant hover:text-light-on-surface"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
            </button>
          </div>
        </label>

        {{-- Confirm Password --}}
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Konfirmasi Kata Sandi</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">lock_reset</span>
            <input
              type="password"
              name="password_confirmation"
              required
              minlength="8"
              autocomplete="new-password"
              placeholder="Ulangi kata sandi"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-3.5 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-light-primary/20"
            >
          </div>
        </label>

        {{-- Submit --}}
        <button
          type="submit"
          class="sm:col-span-2 w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change mt-1"
        >
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">person_add</span>
          <span class="font-label text-label-lg">Daftar &amp; Ajukan Aktivasi Akun</span>
        </button>
      </form>

      {{-- Footer link --}}
      <div class="auth-divider pt-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-center">
        <span class="font-body text-body-sm text-light-on-surface-variant">Sudah memiliki akun aktif?</span>
        <a href="{{ route('login') }}" class="font-label text-label-md text-light-primary hover:underline">Masuk ke Portal Pengurus</a>
      </div>

    </div>
  </main>

</div>
@endsection

@push('scripts')
<script>
  (function () {
    /* ── Password toggle ─────────────────────────────────── */
    var toggleBtn  = document.getElementById('toggle-reg-pass');
    var passInput  = document.getElementById('reg-pass');
    var toggleIcon = toggleBtn ? toggleBtn.querySelector('.material-symbols-outlined') : null;

    if (toggleBtn && passInput && toggleIcon) {
      toggleBtn.addEventListener('click', function () {
        var isHidden = passInput.type === 'password';
        passInput.type = isHidden ? 'text' : 'password';
        toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
      });
    }

    /* ── Background slideshow (5 s interval, cross-fade) ─── */
    var slides    = document.querySelectorAll('.reg-slide');
    var mobSlides = document.querySelectorAll('.mob-slide');
    var current   = 0;

    if (slides.length > 1 || mobSlides.length > 1) {
      setInterval(function () {
        if (slides.length > 1) slides[current].style.opacity = '0';
        if (mobSlides.length > 1) mobSlides[current].style.opacity = '0';

        current = (current + 1) % Math.max(slides.length, mobSlides.length);

        if (slides.length > 1) slides[current].style.opacity = '1';
        if (mobSlides.length > 1) mobSlides[current].style.opacity = '1';
      }, 5000);
    }
  })();
</script>
@endpush
