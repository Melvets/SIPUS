<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="description" content="@yield('meta_desc', 'Portal resmi KSR PMI Unit Universitas Semarang.')">
  <title>@yield('title', 'KSR PMI Unit USM')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  @stack('styles')
</head>
<body class="page-public">

{{-- ============================================================
     NAVBAR
     ============================================================ --}}
<header class="navbar">
  <div class="navbar__inner">
    <a href="{{ route('public.index') }}" class="navbar__brand">
      <div class="navbar__logo">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
      </div>
      <div>
        <div class="navbar__brand-name">KSR PMI Unit USM</div>
        <div class="navbar__brand-sub">Universitas Semarang</div>
      </div>
    </a>

    <nav class="navbar__nav">
      <a href="{{ route('public.index') }}" id="navHome">Home</a>
      <a href="{{ route('public.index') }}#profil"       data-anchor="profil">Profil</a>
      <a href="{{ route('public.index') }}#kepengurusan" data-anchor="kepengurusan">Kepengurusan</a>
      <a href="{{ route('public.index') }}#agenda"       data-anchor="agenda">Agenda</a>
      <a href="{{ route('public.index') }}#berita" data-anchor="berita">Berita Acara</a>
      <a href="{{ route('public.index') }}#pengajuan"    data-anchor="pengajuan">Tim Kesehatan</a>
    </nav>

    <a href="{{ route('login') }}" class="navbar__cta">
      <svg viewBox="0 0 24 24"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/></svg>
      Masuk Pengurus
    </a>

    <button class="navbar__hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>

  <div class="navbar__mobile-menu" id="mobileMenu">
    <a href="{{ route('public.index') }}" id="mobileHome">Home</a>
    <a href="{{ route('public.index') }}#profil"       data-anchor="profil">Profil Organisasi</a>
    <a href="{{ route('public.index') }}#kepengurusan" data-anchor="kepengurusan">Kepengurusan</a>
    <a href="{{ route('public.index') }}#agenda"       data-anchor="agenda">Agenda</a>
    <a href="{{ route('public.index') }}#berita" data-anchor="berita">Berita Acara</a>
    <a href="{{ route('public.index') }}#pengajuan"    data-anchor="pengajuan">Tim Kesehatan</a>
    <a href="{{ route('public.cek-pengajuan') }}">Cek Status Pengajuan</a>
    <a href="{{ route('login') }}" class="nav-cta">Masuk Pengurus →</a>
  </div>
</header>

{{-- ============================================================
     KONTEN HALAMAN
     ============================================================ --}}
@yield('content')

{{-- ============================================================
     FOOTER
     ============================================================ --}}
<footer class="footer">
  <div class="footer__main">
    <div class="footer__top">

      {{-- Info kiri --}}
      <div class="footer__info">
        <div class="footer__brand">
          <div class="footer__logo">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
          </div>
          <div>
            <div class="footer__brand-name">KSR PMI Unit Universitas Semarang</div>
            <div class="footer__brand-sub">Unit Kegiatan Mahasiswa Kepalangmerahan</div>
          </div>
        </div>
        <p class="footer__desc">
          Wadah pengabdian mahasiswa Universitas Semarang di bidang kemanusiaan,
          donor darah, kesiapsiagaan bencana, dan pelayanan pertolongan pertama. Markas:
          Jl. Soekarno Hatta, Tlogosari Kulon, Kec. Pedurungan, Kota Semarang, Jawa
          Tengah 50196.
        </p>
        <div>
          <div class="footer__sosmed-title">Media Sosial Resmi</div>
          <div class="footer__sosmed-links">
            <a href="#" class="footer__sosmed-link">
              <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
              @ksrpmiusm
            </a>
            <a href="#" class="footer__sosmed-link">
              <svg viewBox="0 0 24 24"><path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
              YouTube
            </a>
            <a href="mailto:ksrpmi@usm.ac.id" class="footer__sosmed-link">
              <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
              ksrpmi@usm.ac.id
            </a>
          </div>
        </div>
      </div>

      {{-- Map kanan — card putih --}}
      <div class="footer__map">
        <div class="footer__map-visual">
          <svg viewBox="0 0 600 208" role="img" aria-label="Peta lokasi markas KSR PMI Unit USM" style="width:100%;height:100%;display:block;">
            <rect width="600" height="208" fill="#F1F5F9"/>
            <path d="M0 155 L600 120" stroke="#CBD5E1" stroke-width="14" fill="none"/>
            <path d="M180 0 L220 208" stroke="#CBD5E1" stroke-width="10" fill="none"/>
            <path d="M410 0 L380 208" stroke="#CBD5E1" stroke-width="8"  fill="none"/>
            <rect x="240" y="35" width="130" height="75" rx="6" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
            <text x="305" y="68"  text-anchor="middle" fill="#475569" font-family="Lato,sans-serif" font-size="11" font-weight="700">KAMPUS USM</text>
            <text x="305" y="85"  text-anchor="middle" fill="#B91C1C" font-family="Lato,sans-serif" font-size="10" font-weight="700">Markas KSR PMI</text>
            <text x="115" y="143" fill="#475569" font-family="Lato,sans-serif" font-size="10">Jl. Soekarno Hatta</text>
            <circle cx="305" cy="108" r="10" fill="#B91C1C"/>
            <circle cx="305" cy="108" r="4"  fill="#FFFFFF"/>
          </svg>
          <div class="footer__map-pin">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Markas KSR PMI Unit USM
          </div>
        </div>
        <div class="footer__map-info">
          <div>
            <div class="footer__map-addr">Gedung PKM Universitas Semarang</div>
            <div class="footer__map-addr-sub">Jl. Soekarno Hatta, Pedurungan, Semarang</div>
          </div>
          <a href="https://maps.google.com/?q=Universitas+Semarang" target="_blank" rel="noopener" class="footer__map-btn">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Buka Google Maps
          </a>
        </div>
      </div>

    </div>

    {{-- Bottom bar --}}
    <div class="footer__bottom">
      <span>© 2026 KSR PMI Unit Universitas Semarang. Seluruh hak cipta dilindungi.</span>
      <span>Sistem Informasi Manajemen Kepengurusan · Periode 2026/2027</span>
    </div>
  </div>
</footer>

<script>
(function () {
  /* =========================================================
     CONFIG
     ========================================================= */
  var INDEX_URL  = "{{ route('public.index') }}";
  var IS_INDEX   = {{ request()->routeIs('public.index') ? 'true' : 'false' }};
  var NAVBAR_H   = document.querySelector('.navbar').offsetHeight;

  /* =========================================================
     HAMBURGER
     ========================================================= */
  var hamburger  = document.getElementById('hamburger');
  var mobileMenu = document.getElementById('mobileMenu');

  hamburger.addEventListener('click', function () {
    mobileMenu.classList.toggle('open');
  });

  // Tutup saat klik di luar navbar
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.navbar')) mobileMenu.classList.remove('open');
  });

  /* =========================================================
     SMOOTH SCROLL — fungsi utama
     ========================================================= */
  function scrollToSection(id) {
    var target = document.getElementById(id);
    if (!target) return;
    var top = target.getBoundingClientRect().top + window.pageYOffset - NAVBAR_H - 8;
    window.scrollTo({ top: top, behavior: 'smooth' });
  }

  /* =========================================================
     INTERCEPT SEMUA LINK ANCHOR (desktop + mobile)
     - Kalau sedang di halaman index → scroll langsung
     - Kalau di halaman lain → biarkan navigasi biasa (reload ke index lalu hash jump)
     ========================================================= */
  document.querySelectorAll('[data-anchor]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var anchorId = link.getAttribute('data-anchor');
      if (IS_INDEX) {
        // Sudah di halaman index — scroll tanpa reload
        e.preventDefault();
        mobileMenu.classList.remove('open');
        scrollToSection(anchorId);
      } else {
        // Di halaman lain — navigasi normal ke index + hash
        // Browser akan buka index.php#section lalu kita scroll di sana
        // Tidak perlu preventDefault; biarkan browser navigate
        mobileMenu.classList.remove('open');
      }
    });
  });

    /* =========================================================
     ACTIVE HIGHLIGHT saat scroll (hanya di halaman index)
     - Desktop: .navbar__nav a[data-anchor]
     - Mobile : .navbar__mobile-menu a[data-anchor]
     ========================================================= */
  if (IS_INDEX) {
    var sections = ['profil','kepengurusan','agenda','berita','pengajuan']
      .map(function (id) { return document.getElementById(id); })
      .filter(Boolean);

    var navHome    = document.getElementById('navHome');
    var mobileHome = document.getElementById('mobileHome');

    function setActive(id) {
      var homeActive = (id === null);
      if (navHome)    navHome.classList.toggle('nav-active', homeActive);
      if (mobileHome) mobileHome.classList.toggle('nav-active', homeActive);
      document.querySelectorAll('.navbar__nav [data-anchor]').forEach(function (a) {
        a.classList.toggle('nav-active', a.getAttribute('data-anchor') === id);
      });
      document.querySelectorAll('.navbar__mobile-menu [data-anchor]').forEach(function (a) {
        a.classList.toggle('nav-active', a.getAttribute('data-anchor') === id);
      });
    }

    setActive(null);

    var activeId = null;

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          activeId = entry.target.id;
          setActive(activeId);
        }
      });
    }, {
      rootMargin: '-' + (NAVBAR_H + 20) + 'px 0px -40% 0px',
      threshold: 0
    });
    sections.forEach(function (s) { io.observe(s); });

    window.addEventListener('scroll', function () {
      if (window.pageYOffset < 80) {
        activeId = null;
        setActive(null);
      }
    }, { passive: true });

    if (window.location.hash) {
      var initId = window.location.hash.slice(1);
      setActive(initId);
      setTimeout(function () { scrollToSection(initId); }, 120);
    }
  }

  /* =========================================================
     NAVBAR SHADOW ON SCROLL
     ========================================================= */
  var navbar = document.querySelector('.navbar');
  window.addEventListener('scroll', function () {
    navbar.classList.toggle('scrolled', window.pageYOffset > 10);
  }, { passive: true });

})();
</script>
@stack('scripts')

</body>
</html>




