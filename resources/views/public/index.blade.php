@extends('layouts.public')

@section('title', 'KSR PMI Unit USM — Siap Melayani')
@section('meta_desc', 'Portal resmi KSR PMI Unit Universitas Semarang — agenda kegiatan, pengajuan tim kesehatan, dan sistem manajemen kepengurusan.')

@section('content')

{{-- ============================================================
     ALERT SUCCESS (setelah submit pengajuan)
     ============================================================ --}}
@if(session('success'))
<div style="background:#f0fdf4;border-bottom:1px solid #bbf7d0;padding:14px 32px;">
  <div style="max-width:1280px;margin:0 auto;">
    <strong style="color:#15803d;">✔ {{ session('success') }}</strong>
    @if(session('kode_pengajuan'))
      <div style="margin-top:6px;font-size:14px;color:#166534;">
        Simpan kode pengajuan Anda:
        <strong style="font-family:monospace;font-size:20px;color:var(--clr-red);letter-spacing:1px;margin-left:8px;">
          {{ session('kode_pengajuan') }}
        </strong>
        — gunakan untuk memantau permohonan Anda.
      </div>
    @endif
  </div>
</div>
@endif

{{-- ============================================================
     HERO SECTION
     ============================================================ --}}
<section class="hero">
  <div class="hero__inner">
    {{-- Left: label + judul + desc + aksi + statistik --}}
    <div class="hero__left">
      <div class="section-label">
        <div class="section-label__bar"></div>
        <span class="section-label__text">Unit Kegiatan Mahasiswa · Universitas Semarang</span>
      </div>
      <h1 class="hero__title">Korps Sukarela PMI Unit<br>Universitas Semarang</h1>
      <p class="hero__desc">
        Website resmi KSR PMI Unit USM, agenda kegiatan tervalidasi, berita acara
        kemanusiaan, serta sistem manajemen kepengurusan terpadu periode 2026/2027.
      </p>
      <div class="hero__actions">
        <a href="{{ route('login') }}" class="btn-primary">
          <svg viewBox="0 0 24 24"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/></svg>
          Login
        </a>
        <a href="#pengajuan" class="btn-outline">Ajukan Tim Kesehatan</a>
      </div>
      <div class="hero__stats">
        <div class="hero__stat">
          <div class="hero__stat-num">{{ \App\Models\Anggota::where('status','aktif')->count() ?: 0 }}</div>
          <div class="hero__stat-label">Anggota Aktif</div>
        </div>
        <div class="hero__stat">
          <div class="hero__stat-num">{{ \App\Models\Kegiatan::whereYear('tanggal_mulai', date('Y'))->count() ?: 0 }}</div>
          <div class="hero__stat-label">Agenda Periode Ini</div>
        </div>
        <div class="hero__stat">
          <div class="hero__stat-num">{{ \App\Models\PengajuanTimKesehatan::where('status','disetujui')->count() ?: 0 }}</div>
          <div class="hero__stat-label">Pengajuan Tim Kesehatan</div>
        </div>
      </div>
    </div>

    {{-- Right: slider otomatis --}}
    <div class="hero__right">
      <div class="hero__image-card" id="heroSlider">
        <div class="hero__slide-track" id="heroTrack">
          <div class="hero__slide">
            <img src="{{ asset('images/dokumentasi/pick1.jpg') }}" alt="Relawan KSR PMI Unit USM mempersiapkan perlengkapan pertolongan pertama">
            <div class="hero__image-caption">Kesiapsiagaan Medis &amp; Perlengkapan Pertolongan Pertama Kampus</div>
          </div>
          <div class="hero__slide">
            <img src="{{ asset('images/dokumentasi/pick2.png') }}" alt="Aksi donor darah sukarela KSR PMI Unit USM di Auditorium USM">
            <div class="hero__image-caption">Aksi Donor Darah Sukarela — 164 Kantong Terkumpul</div>
          </div>
          <div class="hero__slide">
            <img src="{{ asset('images/dokumentasi/pick3.png') }}" alt="Simulasi evakuasi tandu dan pertolongan pertama oleh anggota KSR PMI Unit USM">
            <div class="hero__image-caption">Simulasi Evakuasi Tandu &amp; Penyegaran Pertolongan Pertama</div>
          </div>
        </div>
        <div class="hero__dots-top" id="heroDots">
          <div class="hero__dot hero__dot--active" data-idx="0"></div>
          <div class="hero__dot" data-idx="1"></div>
          <div class="hero__dot" data-idx="2"></div>
        </div>
        <button class="hero__slide-btn hero__slide-btn--left" id="heroPrev" aria-label="Sebelumnya">
          <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
        </button>
        <button class="hero__slide-btn hero__slide-btn--right" id="heroNext" aria-label="Berikutnya">
          <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>

{{-- ============================================================
     PROFIL SECTION
     ============================================================ --}}
<section class="profil" id="profil">
  <div class="profil__inner">
    <div class="profil__left reveal reveal--left">
      <div class="section-label">
        <div class="section-label__bar"></div>
        <span class="section-label__text">Profil Organisasi</span>
      </div>
      <h2 class="profil__heading">Deskripsi &amp; Visi Misi</h2>
      <p class="profil__desc">
        Korps Sukarela Palang Merah Indonesia (KSR PMI) Unit Universitas Semarang
        merupakan Unit Kegiatan Mahasiswa yang bergerak di bidang kemanusiaan,
        kepalangmerahan, kesiapsiagaan bencana, donor darah, dan pelayanan
        pertolongan pertama di lingkungan kampus maupun masyarakat.
      </p>
      <div class="profil__quote">
        "Menjunjung tinggi Tujuh Prinsip Dasar Gerakan Internasional Palang Merah dan
        Bulan Sabit Merah dalam setiap pengabdian."
      </div>
    </div>
    <div class="profil__right reveal reveal--right">
      <div class="profil__card">
        <div class="profil__card-visi">
          <div class="profil__card-label">
            <span>Visi Organisasi</span>
            <svg viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
          </div>
          <p class="profil__card-text">
            Menjadikan KSR PMI Unit Universitas Semarang sebagai organisasi relawan kemanusiaan mahasiswa
            yang profesional, tanggap, berintegritas, dan berlandaskan nilai-nilai kepalangmerahan.
          </p>
        </div>
        <div class="profil__card-misi">
          <div class="profil__card-label">
            <span>Misi Organisasi</span>
            <svg viewBox="0 0 24 24"><path d="M14 6l-1-2H5v17h2v-7h5l1 2h7V6h-6zm4 8h-4l-1-2H7V6h5l1 2h5v6z"/></svg>
          </div>
          <div class="profil__misi-list js-reveal-misi">
            <div class="profil__misi-item">
              <span class="profil__misi-num">01</span>
              <p class="profil__misi-text">Menyelenggarakan pendidikan, pelatihan dasar, dan peningkatan kapasitas relawan di bidang pertolongan pertama serta manajemen posko.</p>
            </div>
            <div class="profil__misi-item">
              <span class="profil__misi-num">02</span>
              <p class="profil__misi-text">Memberikan pelayanan tim kesehatan, aksi donor darah rutin, dan bakti sosial kesehatan bagi sivitas akademika dan masyarakat umum.</p>
            </div>
            <div class="profil__misi-item">
              <span class="profil__misi-num">03</span>
              <p class="profil__misi-text">Meningkatkan kesiapsiagaan dan koordinasi tanggap darurat kebencanaan bersama PMI Kota Semarang dan jejaring relawan.</p>
            </div>
            <div class="profil__misi-item">
              <span class="profil__misi-num">04</span>
              <p class="profil__misi-text">Mewujudkan tata kelola administrasi, keuangan, dan inventaris logistik unit yang tertib, transparan, serta tervalidasi.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ============================================================
     KEPENGURUSAN SECTION
     ============================================================ --}}
<section class="kepengurusan" id="kepengurusan">
  <div class="kepengurusan__inner">
    <div class="kepengurusan__header reveal">
      <div>
        <div class="section-label section-label--white" style="margin-bottom:8px;">
          <div class="section-label__bar"></div>
          <span class="section-label__text">Periode 2026/2027</span>
        </div>
        <h2 class="kepengurusan__heading">Struktur Kepengurusan</h2>
        <p class="kepengurusan__desc">Kepengurusan KSR PMI Unit Universitas Semarang Periode 2026/2027.</p>
      </div>
    </div>

    {{-- Row 1: Komandan & Wakil --}}
    <div class="kepeng-row kepeng-row--2 js-kepeng-row">
      <div class="kepeng-card-h kepeng-card-h--photo-left">
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/ndan.png') }}" alt="Foto Komandan Unit KSR PMI USM">
        </div>
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Komandan</div>
          <div class="kepeng-card-h__name">Gading Rakha Mahandiya Paramaninditya</div>
          <div class="kepeng-card-h__nia">NIM. G.211.24.0093</div>
          <p class="kepeng-card-h__desc">Mahasiswa S1 Ilmu Komunikasi. Bertanggung jawab atas arah kebijakan organisasi, koordinasi eksternal, serta validasi eksekutif program kerja dan akun pengurus.</p>
        </div>
      </div>
      <div class="kepeng-card-h kepeng-card-h--photo-left">
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/wadan.png') }}" alt="Foto Wakil Komandan KSR PMI USM">
        </div>
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Wakil Komandan</div>
          <div class="kepeng-card-h__name">Tazkia Annastabela Syarifa</div>
          <div class="kepeng-card-h__nia">NIM. B.211.24.0003</div>
          <p class="kepeng-card-h__desc">Mahasiswa S1 Akuntansi. Mengawasi pelaksanaan operasional harian antar-bidang, validasi laporan keuangan, inventaris logistik, dan pembinaan anggota aktif.</p>
        </div>
      </div>
    </div>

    {{-- Row 2: Sekretaris & Bendahara --}}
    <div class="kepeng-row kepeng-row--2 js-kepeng-row">
      <div class="kepeng-card-h kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Sekretaris</div>
          <div class="kepeng-card-h__name">Camela Desvita Putri</div>
          <div class="kepeng-card-h__nia">NIM. G.211.24.0079</div>
          <p class="kepeng-card-h__desc">Mengelola administrasi surat-menyurat, pengarsipan proposal &amp; LPJ, serta notulensi rapat pengurus.</p>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/sekre.png') }}" alt="Foto Koor Sekretaris KSR PMI USM">
        </div>
      </div>
      <div class="kepeng-card-h kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Bendahara</div>
          <div class="kepeng-card-h__name">Yayuk Susilo Wati</div>
          <div class="kepeng-card-h__nia">NIM. B.211.24.0014</div>
          <p class="kepeng-card-h__desc">Mengelola pemasukan &amp; pengeluaran dana kegiatan, serta penyusunan laporan keuangan periodik.</p>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/bendahara.png') }}" alt="Foto Koor Bendahara KSR PMI USM">
        </div>
      </div>
    </div>

    {{-- Row 3: Bidang-bidang --}}
    <div class="kepeng-row kepeng-row--4 js-kepeng-row">
      <div class="kepeng-card-h kepeng-card-h--bidang kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Devisi Kegiatan</div>
          <div class="kepeng-card-h__name">Lathifa Nasya Safitri</div>
          <div class="kepeng-card-h__sub">Program Kerja & Agenda</div>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/kegiatan.png') }}" alt="Foto Koor Devisi Kegiatan KSR PMI USM">
        </div>
      </div>

      <div class="kepeng-card-h kepeng-card-h--bidang kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Devisi Operasional</div>
          <div class="kepeng-card-h__name">Nayla Ghaizani</div>
          <div class="kepeng-card-h__sub">SDM & Pendelegasian Tim Kesehatan</div>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/op.png') }}" alt="Foto Koor Devisi Operasional KSR PMI USM">
        </div>
      </div>

      <div class="kepeng-card-h kepeng-card-h--bidang kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Devisi Logistik</div>
          <div class="kepeng-card-h__name">Priyo Apriliyanto</div>
          <div class="kepeng-card-h__sub">Pengelolaan Inventaris</div>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/logistik.png') }}" alt="Foto Koor Devisi Logistik KSR PMI USM">
        </div>
      </div>

      <div class="kepeng-card-h kepeng-card-h--bidang kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Koor Devisi Humas</div>
          <div class="kepeng-card-h__name">Anis Nur Mahfiroh</div>
          <div class="kepeng-card-h__sub">Publikasi & Kemitraan</div>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('images/struktur/humas.png') }}" alt="Foto Koor Devisi Humas KSR PMI USM">
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ============================================================
     AGENDA SECTION
     ============================================================ --}}
<section class="agenda" id="agenda">
  <div class="agenda__inner">
    <div class="agenda__header reveal">
      <div class="section-label">
        <div class="section-label__bar"></div>
        <span class="section-label__text">Kalender Resmi</span>
      </div>
      <h2 class="agenda__heading">Agenda Kegiatan</h2>
      <p class="agenda__desc">Jadwal program kerja KSR PMI Unit Universitas Semarang Periode 2026/2027.</p>
    </div>

    <div class="agenda__slider-wrap reveal">
      <button class="agenda__arrow agenda__arrow--left" id="agendaPrev" aria-label="Sebelumnya">
        <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
      </button>
      <div class="agenda__slider" id="agendaSlider">
        @forelse($kegiatan as $k)
          <div class="agenda-card">
            <div class="agenda-card__top">
              <span class="agenda-card__month">{{ \Carbon\Carbon::parse($k->tanggal_mulai)->translatedFormat('F Y') }}</span>
              <span class="badge-green">Disetujui</span>
            </div>
            <h3 class="agenda-card__title">{{ $k->nama_kegiatan }}</h3>
            @if($k->lokasi)
            <div class="agenda-card__location">
              <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              {{ $k->lokasi }}
            </div>
            @endif
            @if($k->deskripsi)
            <p class="agenda-card__desc">{{ Str::limit($k->deskripsi, 120) }}</p>
            @endif
          </div>
        @empty
          <div class="agenda-empty">
            <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>
            <p>Belum ada agenda kegiatan yang terjadwal.</p>
          </div>
        @endforelse
      </div>
      <button class="agenda__arrow agenda__arrow--right" id="agendaNext" aria-label="Berikutnya">
        <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
      </button>
    </div>
  </div>
</section>

{{-- ============================================================
     BERITA ACARA SECTION
     ============================================================ --}}
<section class="berita" id="berita">
  <div class="berita__inner">
    <div class="berita__header reveal">
      <div>
        <h2 class="berita__heading">Berita &amp; Dokumentasi</h2>
        <p class="berita__desc">Rekam jejak kegiatan kemanusiaan dan pelatihan lapangan yang telah terlaksana oleh KSR PMI Unit USM.</p>
      </div>
      <a href="{{ route('public.berita') }}" class="btn-outline" style="white-space:nowrap;flex-shrink:0;">
        Lihat Semua
        <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:currentColor;"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
      </a>
    </div>
    <div class="berita__grid reveal reveal--scale">
      @forelse($beritaTerbaru as $b)
        <div class="berita-card">
          <img src="{{ asset('figma-images/node-331.png') }}" alt="{{ $b->nama_kegiatan }}"
               onerror="this.style.height='160px';this.style.background='#f1f5f9';this.removeAttribute('onerror')">
          <div class="berita-card__body">
            <div class="berita-card__label">
              Berita Acara · {{ \Carbon\Carbon::parse($b->tanggal_mulai)->translatedFormat('d M Y') }}
            </div>
            <h3 class="berita-card__title">{{ $b->nama_kegiatan }}</h3>
            <p class="berita-card__desc">{{ Str::limit($b->deskripsi, 120) }}</p>
          </div>
        </div>
      @empty
        <div class="berita-empty">
          <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
          <p>Belum ada berita acara yang tersedia.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>

{{-- ============================================================
     PENGAJUAN TIM KESEHATAN SECTION
     ============================================================ --}}
<section class="pengajuan" id="pengajuan">
  <div class="pengajuan__inner">
    <div class="pengajuan__left reveal reveal--left">
      <div class="section-label">
        <div class="section-label__bar"></div>
        <span class="section-label__text">Status Awal: Tahap Pengajuan</span>
      </div>
      <h2 class="pengajuan__heading">Pengajuan Tim Kesehatan</h2>
      <p class="pengajuan__desc">
        Fitur ini diperuntukkan bagi panitia kegiatan, UKM, atau unit di Universitas
        Semarang yang membutuhkan dukungan tim kesehatan KSR PMI Unit USM.
      </p>
      <div class="pengajuan__alur">
        <div class="pengajuan__alur-title">Alur Pengajuan Tim Kesehatan:</div>
        <p>1. Isi formulir dengan nama penanggung jawab (PJ), instansi/UKM, dan jadwal kegiatan.</p>
        <p>2. Sistem mencatat status awal permohonan sebagai <span class="mono">menunggu persetujuan</span>.</p>
        <p>3. Komandan/Wakil Komandan &amp; meninjau dan akan menghubungi pihak terkait mengenai permintaan disetujui/tidak disetujui</p>
      </div>
    </div>
    <div class="pengajuan__right reveal reveal--right">
      <div class="form-card">
        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:6px;padding:12px 16px;margin-bottom:16px;font-size:13px;color:var(--clr-red);">
          <ul style="padding-left:16px;">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
        @endif
        <form method="POST" action="{{ route('public.pengajuan.store') }}">
          @csrf
          <div class="form-section">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Nama Penanggung Jawab *</label>
                <input type="text" name="nama_pemohon" class="form-input @error('nama_pemohon') is-invalid @enderror"
                  placeholder="Contoh: Muhammad Nathan Akbar" value="{{ old('nama_pemohon') }}" required>
                @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label class="form-label">Instansi / UKM / Panitia</label>
                <input type="text" name="instansi_pemohon" class="form-input"
                  placeholder="Contoh: BEM FTIK USM" value="{{ old('instansi_pemohon') }}">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Nomor Telepon Aktif *</label>
                <input type="text" name="no_hp_pemohon" class="form-input @error('no_hp_pemohon') is-invalid @enderror"
                  placeholder="08xxxxxxxxxx" value="{{ old('no_hp_pemohon') }}" required>
                @error('no_hp_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label class="form-label">Nama Acara *</label>
                <input type="text" name="nama_acara" class="form-input @error('nama_acara') is-invalid @enderror"
                  placeholder="Contoh: Makrab FTIK" value="{{ old('nama_acara') }}" required>
                @error('nama_acara')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Tanggal Acara *</label>
                <input type="date" name="tanggal_acara" class="form-input @error('tanggal_acara') is-invalid @enderror"
                  min="{{ date('Y-m-d') }}" value="{{ old('tanggal_acara') }}" required>
                @error('tanggal_acara')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label class="form-label">Jenis Kegiatan</label>
                <select name="jenis_kegiatan" class="form-select" id="jenisKegiatan">
                  <option value="Turnamen / Pertandingan Olahraga" {{ old('jenis_kegiatan')==='Turnamen / Pertandingan Olahraga' ? 'selected' : '' }}>Turnamen / Pertandingan Olahraga</option>
                  <option value="Seminar" {{ old('jenis_kegiatan')==='Seminar' ? 'selected' : '' }}>Seminar</option>
                  <option value="Kegiatan Lapangan / Outdoor" {{ old('jenis_kegiatan')==='Kegiatan Lapangan / Outdoor' ? 'selected' : '' }}>Kegiatan Lapangan / Outdoor</option>
                  <option value="Lainnya" {{ old('jenis_kegiatan')==='Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
                <input type="text" name="jenis_kegiatan_lainnya" id="jenisKegiatanLainnya"
                  class="form-input" placeholder="Tuliskan jenis kegiatan..."
                  value="{{ old('jenis_kegiatan_lainnya') }}"
                  style="display:none;margin-top:8px;">
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Tanggal, Lokasi &amp; Jumlah Personel Tim Kesehatan *</label>
              <textarea name="keterangan_tambahan_full" class="form-textarea @error('lokasi_acara') is-invalid @enderror"
                rows="4" placeholder="Tuliskan lokasi acara, estimasi peserta, dan kebutuhan personel..."
                required>{{ old('keterangan_tambahan_full') }}</textarea>
              @error('lokasi_acara')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <input type="hidden" name="lokasi_acara" id="lokasi_hidden" value="{{ old('lokasi_acara','Lihat keterangan') }}">
            <input type="hidden" name="estimasi_peserta" value="{{ old('estimasi_peserta') }}">
            <input type="hidden" name="jumlah_personil_dibutuhkan" value="{{ old('jumlah_personil_dibutuhkan') }}">
            <div class="form-footer">
              <span class="form-footer__hint">Pihak kami akan menghubungi nomor Anda setelah meninjau permohonan.</span>
              <button type="submit" class="form-btn">
                <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                Ajukan Permohonan Tim Kesehatan
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@endsection

@push('scripts')
<script>
  /* ============================================================
     SMOOTH SCROLL
     ============================================================ */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const el = document.getElementById(a.getAttribute('href').slice(1));
      if (el) { e.preventDefault(); el.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  /* ============================================================
     JENIS KEGIATAN — tampilkan input teks jika pilih "Lainnya"
     ============================================================ */
  (function () {
    var select = document.getElementById('jenisKegiatan');
    var input  = document.getElementById('jenisKegiatanLainnya');
    if (!select || !input) return;

    function toggle() {
      var isLainnya = select.value === 'Lainnya';
      input.style.display = isLainnya ? 'block' : 'none';
      input.required      = isLainnya;
    }

    select.addEventListener('change', toggle);
    toggle(); // jalankan saat load (untuk old value)

    // Saat submit: kalau Lainnya, pindahkan nilai input ke select
    select.closest('form').addEventListener('submit', function () {
      if (select.value === 'Lainnya' && input.value.trim()) {
        select.value = input.value.trim();
      }
    });
  })();
  document.querySelector('form')?.addEventListener('submit', function() {
    const ta = this.querySelector('[name="keterangan_tambahan_full"]');
    if (ta && ta.value.trim()) {
      this.querySelector('#lokasi_hidden').value = ta.value.trim().substring(0, 200);
    }
  });

  /* ============================================================
     NAVBAR — shadow on scroll
     ============================================================ */
  (function () {
    const nav = document.querySelector('.navbar');
    if (!nav) return;
    const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 10);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  })();

  /* ============================================================
     SCROLL-REVEAL — IntersectionObserver
     ============================================================ */
  (function () {
    const revealEls    = document.querySelectorAll('.reveal');
    const kepengRows   = document.querySelectorAll('.js-kepeng-row');
    const misiList     = document.querySelector('.js-reveal-misi');

    const ioOptions = { threshold: 0.12 };

    // Generic reveal
    const revealObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObs.unobserve(entry.target);
        }
      });
    }, ioOptions);
    revealEls.forEach(el => revealObs.observe(el));

    // Kepeng row stagger
    const kepengObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          kepengObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    kepengRows.forEach(row => kepengObs.observe(row));

    // Misi list stagger
    if (misiList) {
      const misiObs = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            misiObs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });
      misiObs.observe(misiList);
    }
  })();

  /* ============================================================
     COUNTER — hero stats angka naik
     ============================================================ */
  (function () {
    const nums = document.querySelectorAll('.hero__stat-num:not(.hero__stat-num--red)');
    if (!nums.length) return;

    function animateCount(el) {
      const raw    = el.textContent.trim();
      const target = parseInt(raw.replace(/\D/g, ''), 10);
      if (isNaN(target) || target === 0) return;
      const suffix  = raw.replace(/[\d]/g, '');
      const dur     = 1200;
      const start   = performance.now();
      function step(now) {
        const p = Math.min((now - start) / dur, 1);
        // ease-out quart
        const eased = 1 - Math.pow(1 - p, 4);
        el.textContent = Math.round(eased * target) + suffix;
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }

    const statsBlock = document.querySelector('.hero__stats');
    if (!statsBlock) return;
    let counted = false;
    const statsObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !counted) {
          counted = true;
          nums.forEach(n => animateCount(n));
          statsObs.disconnect();
        }
      });
    }, { threshold: 0.5 });
    statsObs.observe(statsBlock);
  })();

  /* ============================================================
     AGENDA SLIDER
     ============================================================ */
  (function () {
    const slider = document.getElementById('agendaSlider');
    if (!slider) return;
    const CARD_GAP = 20;
    function cardWidth() {
      const card = slider.querySelector('.agenda-card');
      return card ? card.offsetWidth + CARD_GAP : 0;
    }
    document.getElementById('agendaPrev')?.addEventListener('click', () => slider.scrollBy({ left: -cardWidth(), behavior: 'smooth' }));
    document.getElementById('agendaNext')?.addEventListener('click', () => slider.scrollBy({ left: cardWidth(), behavior: 'smooth' }));
    let isDown = false, startX, scrollLeft;
    slider.addEventListener('mousedown', e => { isDown = true; slider.style.cursor = 'grabbing'; startX = e.pageX - slider.offsetLeft; scrollLeft = slider.scrollLeft; });
    slider.addEventListener('mouseleave', () => { isDown = false; slider.style.cursor = ''; });
    slider.addEventListener('mouseup',    () => { isDown = false; slider.style.cursor = ''; });
    slider.addEventListener('mousemove',  e => { if (!isDown) return; e.preventDefault(); slider.scrollLeft = scrollLeft - (e.pageX - slider.offsetLeft - startX) * 1.5; });
  })();

  /* ============================================================
     HERO SLIDER
     ============================================================ */
  (function () {
    const track  = document.getElementById('heroTrack');
    const dots   = document.querySelectorAll('#heroDots .hero__dot');
    const total  = track.querySelectorAll('.hero__slide').length;
    let current  = 0, timer;
    function goTo(idx) {
      current = (idx + total) % total;
      track.style.transform = `translateX(-${current * 100}%)`;
      dots.forEach((d, i) => d.classList.toggle('hero__dot--active', i === current));
    }
    function startAuto() { timer = setInterval(() => goTo(current + 1), 4000); }
    function resetAuto() { clearInterval(timer); startAuto(); }
    document.getElementById('heroNext').addEventListener('click', () => { goTo(current + 1); resetAuto(); });
    document.getElementById('heroPrev').addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    dots.forEach(d => d.addEventListener('click', () => { goTo(+d.dataset.idx); resetAuto(); }));
    startAuto();
  })();
</script>
@endpush
