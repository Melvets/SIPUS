@extends('layouts.auth')

@section('title', 'Login & Autentikasi')

@section('content')
<div class="auth-grid grid grid-cols-1 lg:grid-cols-12">

  {{-- ============================================================
       LEFT: Slideshow background panel (desktop only)
       ============================================================ --}}
  <aside class="hidden lg:block lg:col-span-5 relative overflow-hidden">

    {{-- Slideshow images — stacked, faded in/out via JS --}}
    <div id="login-slides" class="absolute inset-0">
      <img src="{{ asset('images/dokumentasi/pick1.jpg') }}"
           class="login-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:1" alt="">
      <img src="{{ asset('images/dokumentasi/pick2.png') }}"
           class="login-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
      <img src="{{ asset('images/dokumentasi/pick3.png') }}"
           class="login-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
    </div>

    {{-- Red overlay at 50% opacity --}}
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
          <p class="font-body text-body-sm text-white opacity-90">Login ke Sistem Informasi Kepengurusan</p>
        </div>
      </div>

      {{-- Headline --}}
      <h1 class="font-headline text-headline-lg text-white text-balance">
        Sistem Informasi Kepengurusan (SIPUS)
      </h1>

      {{-- Subheading --}}
      <p class="font-body text-body-md text-white opacity-90 max-w-prose">
        Sistem memvalidasi kredensial dan status akun Anda sebelum mengarahkan otomatis ke dasbor kerja masing-masing devisi.
      </p>

    </div>
  </aside>

  {{-- ============================================================
       RIGHT: Login Card
       ============================================================ --}}
  <main class="lg:col-span-7 flex flex-col items-center justify-center p-4 sm:p-10 lg:p-16">

    {{-- Mobile header panel (shown only on < lg) --}}
    <div class="w-full max-w-md lg:hidden mb-4 rounded-lg overflow-hidden relative">

      {{-- Slideshow images mobile --}}
      <img src="{{ asset('images/dokumentasi/pick1.jpg') }}"
           class="login-mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:1" alt="">
      <img src="{{ asset('images/dokumentasi/pick2.png') }}"
           class="login-mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
           style="opacity:0" alt="">
      <img src="{{ asset('images/dokumentasi/pick3.png') }}"
           class="login-mob-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-700"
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
            <p class="font-body text-body-sm text-white opacity-90">Gerbang Hak Akses Terpadu</p>
          </div>
        </div>

        {{-- Headline --}}
        <h1 class="font-headline text-headline-sm text-white">
          Single Sign-On Berbasis Peran Kepengurusan
        </h1>

        {{-- Subheading --}}
        <p class="font-body text-body-sm text-white opacity-90">
          Sistem memvalidasi kredensial dan status akun Anda sebelum mengarahkan otomatis ke dasbor kerja masing-masing bidang.
        </p>

      </div>
    </div>

    <div class="auth-card w-full max-w-md p-6 sm:p-8 flex flex-col gap-6">

      {{-- Card heading --}}
      <div class="flex flex-col gap-1.5">
        <h2 class="font-headline text-headline-lg font-bold text-light-primary">Masuk ke SIPUS</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">
          Masukkan username beserta kata sandi akun KSR PMI Unit USM Anda.
        </p>
      </div>

      {{-- Server-side error / status alert --}}
      @if ($errors->any())
        <div role="alert" class="alert-error p-4 rounded-md border flex items-start gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
          <div class="flex flex-col gap-0.5">
            <p class="font-label text-label-lg">Gagal Masuk</p>
            @foreach ($errors->all() as $error)
              <p class="font-body text-body-sm">{{ $error }}</p>
            @endforeach
          </div>
        </div>
      @endif

      @if (session('status'))
        <div role="alert" class="alert-success p-4 rounded-md border flex items-start gap-3">
          <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
          <p class="font-body text-body-sm">{{ session('status') }}</p>
        </div>
      @endif

      {{-- Login form --}}
      <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
        @csrf

        {{-- Username --}}
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface">Username</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
            <input
              id="username"
              type="text"
              name="username"
              value="{{ old('username') }}"
              required
              autofocus
              autocomplete="username"
              placeholder="username"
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
              id="login-pass"
              type="password"
              name="password"
              required
              autocomplete="current-password"
              placeholder="Kata sandi"
              class="auth-input w-full rounded bg-light-surface-container-lowest border border-light-outline-variant pl-10 pr-10 py-2.5 text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 @error('password') border-light-error @enderror"
            >
            <button
              id="toggle-pass"
              type="button"
              aria-label="Tampilkan atau sembunyikan kata sandi"
              class="auth-pass-toggle absolute right-3 text-light-on-surface-variant hover:text-light-on-surface"
            >
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
            </button>
          </div>
        </label>

        {{-- Remember me --}}
        <label class="inline-flex items-center gap-2 cursor-pointer">
          <input
            type="checkbox"
            name="remember"
            class="rounded border-light-outline-variant text-light-primary focus:ring-light-primary/20"
          >
          <span class="font-body text-body-sm text-light-on-surface-variant">Ingat saya</span>
        </label>

        {{-- Submit --}}
        <button
          type="submit"
          class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container transition-colors duration-state-change"
        >
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">login</span>
          <span class="font-label text-label-lg">Masuk ke Dasbor</span>
        </button>
      </form>

      {{-- Footer links --}}
      <div class="auth-divider pt-4 flex flex-col gap-2">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-center">
          <span class="font-body text-body-sm text-light-on-surface-variant">Belum memiliki akun pengurus?</span>
          <a href="{{ route('register') }}" class="font-label text-label-md text-light-primary hover:underline">Daftar Akun Baru</a>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-center">
          <span class="font-body text-body-sm text-light-on-surface-variant">Butuh dukungan medis acara kampus?</span>
          <a href="{{ route('public.index') }}#pengajuan" class="font-label text-label-md text-light-primary hover:underline">Ajukan Tim Kesehatan</a>
        </div>
      </div>

    </div>
  </main>

</div>
@endsection

@push('scripts')
<script>
  (function () {
    /* ── Password toggle ─────────────────────────────────── */
    var toggleBtn  = document.getElementById('toggle-pass');
    var passInput  = document.getElementById('login-pass');
    var toggleIcon = toggleBtn ? toggleBtn.querySelector('.material-symbols-outlined') : null;

    if (toggleBtn && passInput && toggleIcon) {
      toggleBtn.addEventListener('click', function () {
        var isHidden = passInput.type === 'password';
        passInput.type = isHidden ? 'text' : 'password';
        toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
      });
    }

    /* ── Background slideshow (5 s interval, cross-fade) ─── */
    var slides    = document.querySelectorAll('.login-slide');
    var mobSlides = document.querySelectorAll('.login-mob-slide');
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
