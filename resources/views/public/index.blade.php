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
        — gunakan untuk <a href="{{ route('public.cek-pengajuan') }}" style="color:var(--clr-red);font-weight:700;">cek status</a>.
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
        <span class="section-label__text">UKM Kepalangmerahan · Universitas Semarang</span>
      </div>
      <h1 class="hero__title">Korps Sukarela PMI Unit<br>Universitas Semarang</h1>
      <p class="hero__desc">
        Portal resmi informasi organisasi, agenda kegiatan tervalidasi, berita acara
        kemanusiaan, serta sistem manajemen kepengurusan terpadu periode 2026/2027.
      </p>
      <div class="hero__actions">
        <a href="{{ route('login') }}" class="btn-primary">
          <svg viewBox="0 0 24 24"><path d="M11 7L9.6 8.4l2.6 2.6H2v2h10.2l-2.6 2.6L11 17l5-5-5-5zm9 12h-8v2h8c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-8v2h8v14z"/></svg>
          Masuk ke Sistem Pengurus
        </a>
        <a href="#pengajuan" class="btn-outline">Ajukan Tim Kesehatan</a>
      </div>
      <div class="hero__stats">
        <div class="hero__stat">
          <div class="hero__stat-num">{{ \App\Models\Anggota::where('status','aktif')->count() ?: 128 }}</div>
          <div class="hero__stat-label">Anggota Aktif</div>
        </div>
        <div class="hero__stat">
          <div class="hero__stat-num">{{ \App\Models\Kegiatan::whereYear('tanggal_mulai', date('Y'))->count() ?: 14 }}</div>
          <div class="hero__stat-label">Agenda Periode Ini</div>
        </div>
        <div class="hero__stat">
          <div class="hero__stat-num hero__stat-num--red">24/7</div>
          <div class="hero__stat-label">Siaga Medis Kampus</div>
        </div>
      </div>
    </div>

    {{-- Right: slider otomatis --}}
    <div class="hero__right">
      <div class="hero__image-card" id="heroSlider">
        <div class="hero__slide-track" id="heroTrack">
          <div class="hero__slide">
            <img src="{{ asset('figma-images/node-43.png') }}" alt="Relawan KSR PMI Unit USM mempersiapkan perlengkapan pertolongan pertama">
            <div class="hero__image-caption">Kesiapsiagaan Medis &amp; Perlengkapan Pertolongan Pertama Kampus</div>
          </div>
          <div class="hero__slide">
            <img src="{{ asset('figma-images/node-331.png') }}" alt="Aksi donor darah sukarela KSR PMI Unit USM di Auditorium USM">
            <div class="hero__image-caption">Aksi Donor Darah Sukarela — 164 Kantong Terkumpul</div>
          </div>
          <div class="hero__slide">
            <img src="{{ asset('figma-images/node-340.png') }}" alt="Simulasi evakuasi tandu dan pertolongan pertama oleh anggota KSR PMI Unit USM">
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
        <h2 class="kepengurusan__heading">Struktur Kepengurusan Aktif</h2>
        <p class="kepengurusan__desc">Pimpinan inti dan unsur bidang KSR PMI Unit Universitas Semarang Periode 2026/2027.</p>
      </div>
      <span class="badge-sk">
        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        SK Rektorat Aktif
      </span>
    </div>

    {{-- Row 1: Komandan & Wakil --}}
    <div class="kepeng-row kepeng-row--2 js-kepeng-row">
      <div class="kepeng-card-h kepeng-card-h--photo-left">
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('figma-images/node-204.png') }}" alt="Foto Komandan Unit KSR PMI USM">
        </div>
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Komandan Unit</div>
          <div class="kepeng-card-h__name">Raka Pratama Putra</div>
          <div class="kepeng-card-h__nia">NIA. USM-2023-011</div>
          <p class="kepeng-card-h__desc">Mahasiswa S1 Teknik Sipil. Bertanggung jawab atas arah kebijakan organisasi, koordinasi eksternal PMI Kota Semarang, serta validasi eksekutif program kerja dan akun pengurus.</p>
        </div>
      </div>
      <div class="kepeng-card-h kepeng-card-h--photo-left">
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('figma-images/node-204.png') }}" alt="Foto Wakil Komandan KSR PMI USM">
        </div>
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Wakil Komandan</div>
          <div class="kepeng-card-h__name">Siti Aisyah Rahmawati</div>
          <div class="kepeng-card-h__nia">NIA. USM-2023-018</div>
          <p class="kepeng-card-h__desc">Mahasiswa S1 Manajemen. Mengawasi pelaksanaan operasional harian antar-bidang, validasi laporan keuangan, inventaris logistik, dan pembinaan anggota aktif.</p>
        </div>
      </div>
    </div>

    {{-- Row 2: Sekretaris & Bendahara --}}
    <div class="kepeng-row kepeng-row--2 js-kepeng-row">
      <div class="kepeng-card-h kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Sekretaris Umum</div>
          <div class="kepeng-card-h__name">Dinda Permata Sari</div>
          <div class="kepeng-card-h__nia">NIA. USM-2024-004</div>
          <p class="kepeng-card-h__desc">Mengelola administrasi surat-menyurat, pengarsipan proposal &amp; LPJ, serta notulensi rapat pengurus.</p>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('figma-images/node-204.png') }}" alt="Foto Sekretaris Umum KSR PMI USM">
        </div>
      </div>
      <div class="kepeng-card-h kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">Bendahara Umum</div>
          <div class="kepeng-card-h__name">Fajar Nugroho</div>
          <div class="kepeng-card-h__nia">NIA. USM-2024-009</div>
          <p class="kepeng-card-h__desc">Mengelola pembukuan kas unit, arus pemasukan &amp; pengeluaran kegiatan, serta penyusunan laporan keuangan periodik.</p>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('figma-images/node-204.png') }}" alt="Foto Bendahara Umum KSR PMI USM">
        </div>
      </div>
    </div>

    {{-- Row 3: Bidang-bidang --}}
    <div class="kepeng-row kepeng-row--4 js-kepeng-row">
      @php
        $bidang = [
          ['role'=>'Bidang Kegiatan',    'nama'=>'Rizky Aditya',         'sub'=>'Program Kerja & Agenda'],
          ['role'=>'Bidang Operasional', 'nama'=>'Nabila Azzahra',       'sub'=>'SDM & Tim Kesehatan'],
          ['role'=>'Bidang Logistik',    'nama'=>'Hendrawan Saputra',    'sub'=>'Inventaris & Aset Medis'],
          ['role'=>'Bidang Humas',       'nama'=>'Aulia Putri Maharani', 'sub'=>'Publikasi & Kemitraan'],
        ];
      @endphp
      @foreach($bidang as $b)
      <div class="kepeng-card-h kepeng-card-h--bidang kepeng-card-h--has-photo">
        <div class="kepeng-card-h__body">
          <div class="kepeng-card-h__role">{{ $b['role'] }}</div>
          <div class="kepeng-card-h__name">{{ $b['nama'] }}</div>
          <div class="kepeng-card-h__sub">{{ $b['sub'] }}</div>
        </div>
        <div class="kepeng-card-h__photo">
          <img src="{{ asset('figma-images/node-204.png') }}" alt="Foto {{ $b['role'] }} KSR PMI USM">
        </div>
      </div>
      @endforeach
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
        <span class="section-label__text">Kalender Resmi Unit</span>
      </div>
      <h2 class="agenda__heading">Agenda Kegiatan Publik</h2>
      <p class="agenda__desc">Jadwal kegiatan resmi yang telah disetujui oleh Komandan &amp; Wakil Komandan untuk periode berjalan.</p>
    </div>

    @php
      $agendaStatis = [
        ['bulan'=>'Desember 2026','badge'=>'green','badge_text'=>'Disetujui','judul'=>'Donor Darah Sukarela USM','lokasi'=>'Auditorium Ir. Widjatmoko USM','desc'=>'Aksi donor darah terbuka bagi mahasiswa, dosen, dan masyarakat umum bekerja sama dengan UDD PMI Kota Semarang.'],
        ['bulan'=>'Januari 2027', 'badge'=>'blue', 'badge_text'=>'Terjadwal', 'judul'=>'Diklatsar Angkatan XXVIII','lokasi'=>'Lapangan Utama & Bumi Perkemahan','desc'=>'Pendidikan dan pelatihan dasar kepalangmerahan, pertolongan pertama, serta manajemen posko bagi calon anggota.'],
        ['bulan'=>'Januari 2027', 'badge'=>'blue', 'badge_text'=>'Terjadwal', 'judul'=>'Siaga Medis Wisuda ke-74','lokasi'=>'Gelora Prof. Sudarto USM','desc'=>'Penugasan delegasi tim kesehatan dan unit tandu untuk mendukung kelancaran prosesi wisuda universitas.'],
        ['bulan'=>'Februari 2027','badge'=>'blue', 'badge_text'=>'Terjadwal', 'judul'=>'Bakti Sosial Kesehatan','lokasi'=>'Kelurahan Tlogosari Kulon','desc'=>'Pemeriksaan tekanan darah gratis, edukasi PHBS, dan penyuluhan pertolongan pertama keluarga.'],
        ['bulan'=>'Maret 2027',   'badge'=>'blue', 'badge_text'=>'Terjadwal', 'judul'=>'Pelatihan PPGD Lanjutan','lokasi'=>'Kampus USM Gedung F','desc'=>'Pelatihan penanggulangan penderita gawat darurat tingkat lanjut bagi anggota aktif bersertifikat.'],
        ['bulan'=>'April 2027',   'badge'=>'blue', 'badge_text'=>'Terjadwal', 'judul'=>'HUT KSR PMI Unit USM','lokasi'=>'Aula Rektorat USM','desc'=>'Peringatan hari ulang tahun KSR PMI Unit USM disertai pameran dokumentasi dan pengukuhan anggota baru.'],
      ];
    @endphp

    <div class="agenda__slider-wrap reveal">
      <button class="agenda__arrow agenda__arrow--left" id="agendaPrev" aria-label="Sebelumnya">
        <svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
      </button>
      <div class="agenda__slider" id="agendaSlider">
        @if($kegiatan->isEmpty())
          @foreach($agendaStatis as $ag)
          <div class="agenda-card">
            <div class="agenda-card__top">
              <span class="agenda-card__month">{{ $ag['bulan'] }}</span>
              @if($ag['badge']==='green')
                <span class="badge-green">{{ $ag['badge_text'] }}</span>
              @else
                <span class="badge-blue">{{ $ag['badge_text'] }}</span>
              @endif
            </div>
            <h3 class="agenda-card__title">{{ $ag['judul'] }}</h3>
            <div class="agenda-card__location">
              <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              {{ $ag['lokasi'] }}
            </div>
            <p class="agenda-card__desc">{{ $ag['desc'] }}</p>
          </div>
          @endforeach
        @else
          @foreach($kegiatan as $k)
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
          @endforeach
        @endif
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
        <h2 class="berita__heading">Berita Acara &amp; Dokumentasi</h2>
        <p class="berita__desc">Rekam jejak kegiatan kemanusiaan dan pelatihan lapangan yang telah terlaksana oleh KSR PMI Unit USM.</p>
      </div>
      <a href="{{ route('public.berita') }}" class="btn-outline" style="white-space:nowrap;flex-shrink:0;">
        Lihat Semua
        <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:currentColor;"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
      </a>
    </div>
    <div class="berita__grid reveal reveal--scale">
      <div class="berita-card">
        <img src="{{ asset('figma-images/node-331.png') }}" alt="Dokumentasi kegiatan donor darah mahasiswa di Auditorium USM"
             onerror="this.style.height='160px';this.style.background='#f1f5f9';this.removeAttribute('onerror')">
        <div class="berita-card__body">
          <div class="berita-card__label">Berita Acara · 18 Nov 2026</div>
          <h3 class="berita-card__title">164 Kantong Darah Terkumpul pada Aksi Donor Darah Triwulan IV</h3>
          <p class="berita-card__desc">Kegiatan diikuti oleh 210 pendaftar dari sivitas akademika Universitas Semarang dengan dukungan penuh tim medis UDD PMI Kota Semarang.</p>
        </div>
      </div>
      <div class="berita-card">
        <img src="{{ asset('figma-images/node-340.png') }}" alt="Dokumentasi simulasi evakuasi tandu oleh anggota KSR PMI Unit USM"
             onerror="this.style.height='160px';this.style.background='#f1f5f9';this.removeAttribute('onerror')">
        <div class="berita-card__body">
          <div class="berita-card__label">Berita Acara · 02 Nov 2026</div>
          <h3 class="berita-card__title">Simulasi Evakuasi Darurat &amp; Penyegaran Materi Pertolongan Pertama</h3>
          <p class="berita-card__desc">Sebanyak 42 anggota aktif mengikuti latihan gabungan teknik pembidaian, resusitasi jantung paru, dan mobilisasi tandu di lapangan kampus.</p>
        </div>
      </div>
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
        <span class="section-label__text">Status Awal: Menunggu Persetujuan</span>
      </div>
      <h2 class="pengajuan__heading">Pengajuan Tim Kesehatan</h2>
      <p class="pengajuan__desc">
        Fitur ini diperuntukkan bagi panitia kegiatan, UKM, atau unit di Universitas
        Semarang yang membutuhkan dukungan tim kesehatan dan unit pertolongan
        pertama KSR PMI Unit USM.
      </p>
      <div class="pengajuan__alur">
        <div class="pengajuan__alur-title">Alur Pengajuan Tim Kesehatan:</div>
        <p>1. Isi formulir dengan nama penanggung jawab, instansi/UKM, dan jadwal kegiatan.</p>
        <p>2. Sistem mencatat status awal permohonan sebagai <span class="mono">menunggu_persetujuan</span>.</p>
        <p>3. Komandan/Wakil Komandan &amp; Bidang Operasional meninjau dan menugaskan personel medis.</p>
      </div>
      <div style="margin-top:8px;">
        <a href="{{ route('public.cek-pengajuan') }}" class="btn-outline" style="display:inline-flex;">
          <svg viewBox="0 0 24 24" style="width:16px;height:16px;fill:var(--clr-dark);margin-right:6px;"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
          Cek Status Pengajuan
        </a>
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
                  placeholder="Contoh: Bagas Pratama" value="{{ old('nama_pemohon') }}" required>
                @error('nama_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label class="form-label">Instansi / UKM / Panitia</label>
                <input type="text" name="instansi_pemohon" class="form-input"
                  placeholder="Contoh: UKM Olahraga USM" value="{{ old('instansi_pemohon') }}">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Email / Kontak Aktif</label>
                <input type="text" name="no_hp_pemohon" class="form-input @error('no_hp_pemohon') is-invalid @enderror"
                  placeholder="08xxxxxxxxxx" value="{{ old('no_hp_pemohon') }}" required>
                @error('no_hp_pemohon')<div class="invalid-feedback">{{ $message }}</div>@enderror
              </div>
              <div class="form-group">
                <label class="form-label">Nama Acara *</label>
                <input type="text" name="nama_acara" class="form-input @error('nama_acara') is-invalid @enderror"
                  placeholder="Contoh: Turnamen Futsal USM" value="{{ old('nama_acara') }}" required>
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
                <select name="jenis_kegiatan" class="form-select">
                  <option value="Turnamen / Pertandingan Olahraga" {{ old('jenis_kegiatan')==='Turnamen / Pertandingan Olahraga' ? 'selected' : '' }}>Turnamen / Pertandingan Olahraga</option>
                  <option value="Wisuda / Acara Formal" {{ old('jenis_kegiatan')==='Wisuda / Acara Formal' ? 'selected' : '' }}>Wisuda / Acara Formal</option>
                  <option value="Seminar / Pameran" {{ old('jenis_kegiatan')==='Seminar / Pameran' ? 'selected' : '' }}>Seminar / Pameran</option>
                  <option value="Kegiatan Lapangan / Outdoor" {{ old('jenis_kegiatan')==='Kegiatan Lapangan / Outdoor' ? 'selected' : '' }}>Kegiatan Lapangan / Outdoor</option>
                  <option value="Lainnya" {{ old('jenis_kegiatan')==='Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Tanggal, Lokasi &amp; Kebutuhan Tim Kesehatan *</label>
              <textarea name="keterangan_tambahan_full" class="form-textarea @error('lokasi_acara') is-invalid @enderror"
                rows="4" placeholder="Tuliskan lokasi acara, estimasi peserta, dan kebutuhan personel/tandu..."
                required>{{ old('keterangan_tambahan_full') }}</textarea>
              @error('lokasi_acara')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <input type="hidden" name="lokasi_acara" id="lokasi_hidden" value="{{ old('lokasi_acara','Lihat keterangan') }}">
            <input type="hidden" name="estimasi_peserta" value="{{ old('estimasi_peserta') }}">
            <input type="hidden" name="jumlah_personil_dibutuhkan" value="{{ old('jumlah_personil_dibutuhkan') }}">
            <div class="form-footer">
              <span class="form-footer__hint">Tim kesehatan akan ditugaskan setelah permohonan disetujui.</span>
              <button type="submit" class="form-btn">
                <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                Ajukan Tim Kesehatan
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
     FORM — isi lokasi_hidden dari textarea
     ============================================================ */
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
