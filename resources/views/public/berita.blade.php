<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Arsip resmi berita acara dan dokumentasi kegiatan KSR PMI Unit Universitas Semarang.">
  <title>Berita Acara &amp; Dokumentasi — KSR PMI Unit USM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    /* =====================================================
       Berita Acara Page Styles
       ===================================================== */

    /* ---- Page Header ---- */
    .bp-header {
      background: #fff;
      border-bottom: 1px solid var(--clr-border);
    }
    .bp-header__inner {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 48px 32px 32px;
      display: flex;
      flex-direction: column;
      gap: 24px;
    }
    .bp-header__meta {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .bp-header__meta-bar {
      width: 32px; height: 2px;
      background: var(--clr-red);
      border-radius: 2px;
      flex-shrink: 0;
    }
    .bp-header__meta-text {
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 11px;
      letter-spacing: 0.8px;
      text-transform: uppercase;
      color: var(--clr-red);
    }
    .bp-header__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 44px;
      line-height: 52px;
      letter-spacing: -0.5px;
      color: var(--clr-dark);
    }
    .bp-header__desc {
      font-family: var(--font-lato);
      font-size: 16px;
      line-height: 24px;
      color: var(--clr-muted);
      max-width: 720px;
    }

    /* ---- Filter Bar ---- */
    .bp-filter {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      padding-top: 20px;
      border-top: 1px solid var(--clr-border);
    }
    .bp-filter__tabs {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }
    .bp-filter__tab {
      padding: 8px 14px;
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 12px;
      cursor: pointer;
      border: 1px solid var(--clr-border);
      background: var(--clr-snow);
      color: var(--clr-dark);
      transition: background .15s, border-color .15s, color .15s;
    }
    .bp-filter__tab:hover  { border-color: var(--clr-red); color: var(--clr-red); }
    .bp-filter__tab.active { background: var(--clr-red); border-color: var(--clr-red); color: #fff; }
    .bp-search {
      position: relative;
      width: 280px;
    }
    .bp-search__icon {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      width: 16px; height: 16px;
      fill: var(--clr-muted);
      pointer-events: none;
    }
    .bp-search__input {
      width: 100%;
      padding: 9px 12px 9px 34px;
      border: 1px solid var(--clr-border);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-size: 13px;
      color: var(--clr-dark);
      background: #fff;
      outline: none;
      transition: border-color .2s;
    }
    .bp-search__input:focus { border-color: var(--clr-red); }
    .bp-search__input::placeholder { color: var(--clr-muted); }

    /* ---- Featured Article ---- */
    .bp-featured {
      background: var(--clr-snow);
      padding: 40px 0;
    }
    .bp-featured__inner {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 0 32px;
    }
    .bp-featured__card {
      background: #fff;
      border: 1px solid var(--clr-border);
      border-top: 2px solid var(--clr-red);
      border-radius: 8px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 7fr 5fr;
    }
    .bp-featured__img {
      width: 100%;
      height: 100%;
      min-height: 280px;
      object-fit: cover;
      display: block;
    }
    .bp-featured__body {
      padding: 32px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 20px;
    }
    .bp-featured__top { display: flex; flex-direction: column; gap: 12px; }
    .bp-featured__meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .bp-featured__date {
      font-family: var(--font-mono);
      font-size: 12px;
      font-weight: 700;
      color: var(--clr-red);
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }
    .bp-featured__badge {
      padding: 2px 10px;
      background: var(--clr-green-bg);
      border-radius: 999px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 11px;
      color: var(--clr-green);
      white-space: nowrap;
    }
    .bp-featured__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 22px;
      line-height: 30px;
      color: var(--clr-dark);
    }
    .bp-featured__excerpt {
      font-family: var(--font-lato);
      font-size: 14px;
      line-height: 22px;
      color: var(--clr-muted);
    }
    .bp-featured__footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-top: 16px;
      border-top: 1px solid var(--clr-border);
    }
    .bp-featured__location-name {
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 13px;
      color: var(--clr-dark);
    }
    .bp-featured__location-sub {
      font-family: var(--font-lato);
      font-size: 12px;
      color: var(--clr-muted);
      margin-top: 2px;
    }
    .bp-read-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 10px 18px;
      background: var(--clr-red);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 13px;
      color: #fff;
      cursor: pointer;
      border: none;
      transition: background .2s;
      white-space: nowrap;
      flex-shrink: 0;
    }
    .bp-read-btn:hover { background: var(--clr-red-dk); }
    .bp-read-btn svg { width: 16px; height: 16px; fill: #fff; }

    /* ---- Archive Grid ---- */
    .bp-archive {
      background: var(--clr-snow);
      padding: 0 0 56px;
    }
    .bp-archive__inner {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 0 32px;
    }
    .bp-archive__header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 24px;
    }
    .bp-archive__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 20px;
      color: var(--clr-dark);
    }
    .bp-archive__count {
      font-family: var(--font-mono);
      font-size: 13px;
      color: var(--clr-muted);
    }
    .bp-archive__grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    /* ---- News Card ---- */
    .bp-card {
      background: #fff;
      border: 1px solid var(--clr-border);
      border-radius: 8px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: box-shadow .2s, border-color .2s;
    }
    .bp-card:hover { box-shadow: 0 4px 20px rgba(185,28,28,.1); border-color: var(--clr-red); }
    .bp-card__img {
      width: 100%;
      height: 192px;
      object-fit: cover;
      display: block;
    }
    .bp-card__body {
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
      flex: 1;
    }
    .bp-card__content { display: flex; flex-direction: column; gap: 8px; }
    .bp-card__meta-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .bp-card__date {
      font-family: var(--font-mono);
      font-size: 12px;
      font-weight: 700;
      color: var(--clr-red);
    }
    .bp-card__cat {
      padding: 2px 8px;
      background: var(--clr-snow);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 11px;
      color: var(--clr-muted);
      border: 1px solid var(--clr-border);
      white-space: nowrap;
    }
    .bp-card__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 15px;
      line-height: 22px;
      color: var(--clr-dark);
    }
    .bp-card__excerpt {
      font-family: var(--font-lato);
      font-size: 13px;
      line-height: 20px;
      color: var(--clr-muted);
    }
    .bp-card__link {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 13px;
      color: var(--clr-red);
      cursor: pointer;
      background: none;
      border: none;
      padding: 0;
      transition: text-decoration .1s;
    }
    .bp-card__link:hover { text-decoration: underline; }
    .bp-card__link svg { width: 16px; height: 16px; fill: var(--clr-red); }

    /* ---- Empty state ---- */
    .bp-empty {
      grid-column: 1 / -1;
      text-align: center;
      padding: 80px 0;
    }
    .bp-empty__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 18px;
      color: var(--clr-dark);
      margin-bottom: 8px;
    }
    .bp-empty__desc {
      font-family: var(--font-lato);
      font-size: 14px;
      color: var(--clr-muted);
    }

    /* ---- Article Modal ---- */
    .bp-modal-backdrop {
      position: fixed;
      inset: 0;
      z-index: 50;
      background: rgba(15,23,42,.6);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }
    .bp-modal {
      background: #fff;
      border: 1px solid var(--clr-border);
      border-radius: 8px;
      max-width: 640px;
      width: 100%;
      overflow: hidden;
      max-height: 90vh;
      display: flex;
      flex-direction: column;
    }
    .bp-modal__header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 24px;
      border-bottom: 1px solid var(--clr-border);
      flex-shrink: 0;
    }
    .bp-modal__meta {
      font-family: var(--font-mono);
      font-size: 12px;
      color: var(--clr-red);
      text-transform: uppercase;
      letter-spacing: 0.3px;
    }
    .bp-modal__close {
      width: 32px; height: 32px;
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: none;
      background: none;
      cursor: pointer;
      color: var(--clr-muted);
      transition: background .15s;
    }
    .bp-modal__close:hover { background: var(--clr-snow); }
    .bp-modal__close svg { width: 20px; height: 20px; fill: var(--clr-muted); }
    .bp-modal__img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
      flex-shrink: 0;
    }
    .bp-modal__body {
      padding: 24px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .bp-modal__title {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 20px;
      line-height: 28px;
      color: var(--clr-dark);
    }
    .bp-modal__location {
      font-family: var(--font-lato);
      font-size: 13px;
      color: var(--clr-muted);
    }
    .bp-modal__text {
      font-family: var(--font-lato);
      font-size: 14px;
      line-height: 22px;
      color: var(--clr-dark);
    }

    /* ---- Footer ---- */
    .bp-footer {
      background: #991B1B;
      color: #fff;
    }
    .bp-footer__inner {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 48px 32px 0;
      display: grid;
      grid-template-columns: 6fr 6fr;
      gap: 48px;
      align-items: start;
    }
    .bp-footer__brand { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .bp-footer__logo {
      width: 42px; height: 42px;
      background: rgba(255,255,255,.15);
      border-radius: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .bp-footer__logo svg { width: 22px; height: 22px; fill: #fff; }
    .bp-footer__brand-name {
      font-family: var(--font-poppins);
      font-weight: 700;
      font-size: 15px;
      color: #fff;
    }
    .bp-footer__brand-sub {
      font-family: var(--font-lato);
      font-size: 12px;
      color: rgba(255,255,255,.7);
    }
    .bp-footer__desc {
      font-family: var(--font-lato);
      font-size: 14px;
      line-height: 22px;
      color: rgba(255,255,255,.8);
      margin-bottom: 20px;
    }
    .bp-footer__sosmed-label {
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: rgba(255,255,255,.5);
      margin-bottom: 10px;
    }
    .bp-footer__sosmed-links { display: flex; flex-wrap: wrap; gap: 8px; }
    .bp-footer__sosmed-link {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 13px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.18);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 12px;
      color: rgba(255,255,255,.85);
      transition: background .2s;
    }
    .bp-footer__sosmed-link:hover { background: rgba(255,255,255,.2); color: #fff; }
    .bp-footer__sosmed-link svg { width: 14px; height: 14px; fill: rgba(255,255,255,.85); }
    .bp-footer__map-card {
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
    }
    .bp-footer__map-visual {
      width: 100%;
      height: 160px;
      background: #f1f5f9;
      position: relative;
    }
    .bp-footer__map-visual svg { width: 100%; height: 100%; }
    .bp-footer__map-pin {
      position: absolute;
      top: 10px;
      left: 10px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 10px;
      background: #fff;
      border: 1px solid var(--clr-border);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 12px;
      color: var(--clr-dark);
      box-shadow: 0 1px 4px rgba(0,0,0,.1);
    }
    .bp-footer__map-pin svg { width: 14px; height: 14px; fill: var(--clr-red); flex-shrink: 0; }
    .bp-footer__map-info {
      padding: 14px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      background: #fff;
    }
    .bp-footer__map-addr {
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 13px;
      color: var(--clr-dark);
    }
    .bp-footer__map-addr-sub {
      font-family: var(--font-lato);
      font-size: 12px;
      color: var(--clr-muted);
    }
    .bp-footer__map-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 14px;
      background: var(--clr-red);
      border-radius: 4px;
      font-family: var(--font-lato);
      font-weight: 700;
      font-size: 12px;
      color: #fff;
      white-space: nowrap;
      flex-shrink: 0;
      transition: background .2s;
    }
    .bp-footer__map-btn:hover { background: var(--clr-red-dk); color: #fff; }
    .bp-footer__map-btn svg { width: 14px; height: 14px; fill: #fff; }
    .bp-footer__bottom {
      max-width: var(--max-w);
      margin: 0 auto;
      padding: 20px 32px;
      border-top: 1px solid rgba(255,255,255,.12);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      font-family: var(--font-lato);
      font-size: 12px;
      color: rgba(255,255,255,.55);
    }

    /* ---- Responsive ---- */
    @media (max-width: 1024px) {
      .bp-featured__card { grid-template-columns: 1fr; }
      .bp-featured__img  { height: 240px; min-height: unset; }
      .bp-archive__grid  { grid-template-columns: repeat(2, 1fr); }
      .bp-footer__inner  { grid-template-columns: 1fr; gap: 32px; }
      .bp-header__title  { font-size: 32px; line-height: 42px; }
    }
    @media (max-width: 768px) {
      .bp-header__inner  { padding: 32px 16px 24px; }
      .bp-header__title  { font-size: 26px; line-height: 34px; }
      .bp-featured__inner { padding: 0 16px; }
      .bp-featured__body  { padding: 20px; }
      .bp-archive__inner  { padding: 0 16px; }
      .bp-archive__grid   { grid-template-columns: 1fr; }
      .bp-footer__inner   { padding: 32px 16px 0; }
      .bp-footer__bottom  { padding: 16px; flex-direction: column; align-items: flex-start; }
      .bp-search          { width: 100%; }
    }
  </style>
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
      <a href="{{ route('public.index') }}">Home</a>
      <a href="{{ route('public.index') }}#profil">Profil</a>
      <a href="{{ route('public.index') }}#kepengurusan">Kepengurusan</a>
      <a href="{{ route('public.index') }}#agenda">Agenda</a>
      <a href="{{ route('public.berita') }}" class="nav-active">Berita Acara</a>
      <a href="{{ route('public.index') }}#pengajuan">Tim Kesehatan</a>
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
    <a href="{{ route('public.index') }}">Home</a>
    <a href="{{ route('public.index') }}#profil">Profil Organisasi</a>
    <a href="{{ route('public.index') }}#kepengurusan">Struktur Kepengurusan</a>
    <a href="{{ route('public.index') }}#agenda">Agenda Kegiatan</a>
    <a href="{{ route('public.berita') }}" class="nav-active">Berita Acara &amp; Dokumentasi</a>
    <a href="{{ route('public.index') }}#pengajuan">Pengajuan Tim Kesehatan</a>
    <a href="{{ route('login') }}" class="nav-cta">Masuk Pengurus →</a>
  </div>
</header>

{{-- ============================================================
     PAGE HEADER & FILTER BAR
     ============================================================ --}}
<section class="bp-header">
  <div class="bp-header__inner">
    <div>
      <div class="bp-header__meta">
        <div class="bp-header__meta-bar"></div>
        <span class="bp-header__meta-text">Publikasi &amp; Dokumentasi · Bidang Humas</span>
      </div>
      <h1 class="bp-header__title" style="margin-top:12px;">Berita Acara &amp; Dokumentasi</h1>
      <p class="bp-header__desc" style="margin-top:8px;">
        Arsip resmi laporan pelaksanaan kegiatan, aksi donor darah, pelatihan lapangan, dan penugasan siaga medis KSR PMI Unit Universitas Semarang.
      </p>
    </div>

    <div class="bp-filter">
      <div class="bp-filter__tabs" id="filterTabs">
        <button class="bp-filter__tab active" data-filter="Semua">Semua</button>
        <button class="bp-filter__tab" data-filter="Donor Darah">Donor Darah</button>
        <button class="bp-filter__tab" data-filter="Pelatihan">Pelatihan &amp; Diklatsar</button>
        <button class="bp-filter__tab" data-filter="Siaga Medis">Siaga Medis</button>
        <button class="bp-filter__tab" data-filter="Bakti Sosial">Bakti Sosial</button>
      </div>
      <div class="bp-search">
        <svg class="bp-search__icon" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input id="newsSearch" type="search" class="bp-search__input" placeholder="Cari judul atau lokasi kegiatan...">
      </div>
    </div>
  </div>
</section>

{{-- ============================================================
     FEATURED ARTICLE
     ============================================================ --}}
@php
  $featured = [
    'date'     => 'Laporan Utama · 18 Nov 2026',
    'title'    => '164 Kantong Darah Terkumpul pada Aksi Donor Darah Triwulan IV',
    'excerpt'  => 'Kegiatan diikuti oleh 210 pendaftar dari sivitas akademika Universitas Semarang di Auditorium Ir. Widjatmoko dengan dukungan penuh tim medis UDD PMI Kota Semarang.',
    'body'     => 'KSR PMI Unit Universitas Semarang kembali menyelenggarakan aksi donor darah sukarela triwulan IV bekerja sama dengan UDD PMI Kota Semarang. Dari 210 pendaftar mahasiswa, dosen, dan tenaga kependidikan, sebanyak 164 pendonor dinyatakan lolos skrining medis. Seluruh dokumentasi dan laporan pertanggungjawaban kegiatan telah divalidasi oleh Komandan Unit.',
    'bidang'   => 'Bidang Humas & Kegiatan',
    'lokasi'   => 'Auditorium Ir. Widjatmoko USM',
    'img'      => 'figma-images/node-331.png',
    'cat'      => 'Donor Darah',
  ];
@endphp
<section class="bp-featured">
  <div class="bp-featured__inner">
    <article class="bp-featured__card">
      <img src="{{ asset($featured['img']) }}" alt="{{ $featured['title'] }}" class="bp-featured__img">
      <div class="bp-featured__body">
        <div class="bp-featured__top">
          <div class="bp-featured__meta-row">
            <span class="bp-featured__date">{{ $featured['date'] }}</span>
            <span class="bp-featured__badge">Terverifikasi</span>
          </div>
          <h2 class="bp-featured__title">{{ $featured['title'] }}</h2>
          <p class="bp-featured__excerpt">{{ $featured['excerpt'] }}</p>
        </div>
        <div class="bp-featured__footer">
          <div>
            <div class="bp-featured__location-name">{{ $featured['bidang'] }}</div>
            <div class="bp-featured__location-sub">{{ $featured['lokasi'] }}</div>
          </div>
          <button type="button" class="bp-read-btn" data-article-id="0">
            Baca Laporan
            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
          </button>
        </div>
      </div>
    </article>
  </div>
</section>

{{-- ============================================================
     ARCHIVE GRID
     ============================================================ --}}
@php
  $articles = [
    [
      'id'      => 1,
      'cat'     => 'Pelatihan',
      'date'    => '02 Nov 2026',
      'title'   => 'Simulasi Evakuasi Darurat & Penyegaran Materi Pertolongan Pertama',
      'excerpt' => 'Sebanyak 42 anggota aktif mengikuti latihan gabungan teknik pembidaian, resusitasi jantung paru, dan mobilisasi tandu di lapangan kampus.',
      'body'    => 'Sebanyak 42 anggota aktif mengikuti penyegaran keterampilan lapangan yang meliputi teknik pembidaian fraktur, resusitasi jantung paru (RJP), serta prosedur mobilisasi pasien menggunakan tandu lipat. Kegiatan ini merupakan persiapan rutin sebelum penugasan siaga medis semester genap.',
      'lokasi'  => 'Lapangan Utama USM · Bidang Operasional',
      'img'     => 'figma-images/node-340.png',
    ],
    [
      'id'      => 2,
      'cat'     => 'Siaga Medis',
      'date'    => '21 Okt 2026',
      'title'   => 'Delegasi 16 Personel Medis Kawal Prosesi Wisuda ke-73 USM',
      'excerpt' => 'Tim kesehatan siaga penuh di empat titik Gelora Prof. Sudarto dan menangani 19 kasus kelelahan ringan selama upacara berlangsung.',
      'body'    => 'Sebanyak 16 personel tim kesehatan ditugaskan pada empat posko siaga di area Gelora Prof. Sudarto. Selama prosesi berlangsung, tim menangani 19 kasus kelelahan ringan dan dehidrasi dengan respons cepat di bawah koordinasi Bidang Operasional.',
      'lokasi'  => 'Gelora Prof. Sudarto USM · Bidang Operasional',
      'img'     => 'figma-images/node-43.png',
    ],
    [
      'id'      => 3,
      'cat'     => 'Bakti Sosial',
      'date'    => '10 Okt 2026',
      'title'   => 'Layanan Cek Tekanan Darah Gratis bagi 140 Warga Tlogosari Kulon',
      'excerpt' => 'KSR PMI Unit USM berkolaborasi dengan puskesmas setempat menggelar pemeriksaan kesehatan dasar dan edukasi PHBS bagi lansia.',
      'body'    => 'Dalam rangka pengabdian masyarakat, KSR PMI Unit USM membuka layanan pemeriksaan tekanan darah gratis dan penyuluhan perilaku hidup bersih dan sehat (PHBS) bagi 140 warga sekitar kampus, khususnya kelompok lanjut usia.',
      'lokasi'  => 'Kelurahan Tlogosari Kulon · Bidang Humas & Operasional',
      'img'     => 'figma-images/node-331.png',
    ],
    [
      'id'      => 4,
      'cat'     => 'Pelatihan',
      'date'    => '28 Sep 2026',
      'title'   => 'Audit & Uji Kesiapan Aset Logistik Medis Semester Ganjil',
      'excerpt' => 'Bidang Logistik bersama Bidang Operasional melakukan pengecekan kelayakan 4 unit tandu lipat, tabung oksigen, dan 12 tas P3K lapangan.',
      'body'    => 'Bidang Logistik melakukan pemeriksaan berkala terhadap seluruh perlengkapan medis darurat, mencakup 4 unit tandu lipat, 2 tabung oksigen portabel, dan 12 tas P3K lapangan. Seluruh aset dinyatakan layak pakai dan tercatat dalam buku inventaris tervalidasi.',
      'lokasi'  => 'Markas PKM KSR PMI Unit USM · Bidang Logistik',
      'img'     => 'figma-images/node-340.png',
    ],
    [
      'id'      => 5,
      'cat'     => 'Donor Darah',
      'date'    => '19 Agu 2026',
      'title'   => 'Aksi Donor Darah Mahasiswa Baru Periode Pengenalan Kampus',
      'excerpt' => 'Sebanyak 138 kantong darah berhasil disalurkan ke UDD PMI Kota Semarang dengan partisipasi aktif panitia ospek dan mahasiswa baru.',
      'body'    => 'Kegiatan donor darah perdana tahun akademik 2026/2027 mencatat partisipasi tinggi dari mahasiswa baru dan panitia pengenalan kampus, menghasilkan 138 kantong darah yang langsung disalurkan ke UDD PMI Kota Semarang.',
      'lokasi'  => 'Gedung Serba Guna USM · Bidang Kegiatan',
      'img'     => 'figma-images/node-331.png',
    ],
    [
      'id'      => 6,
      'cat'     => 'Siaga Medis',
      'date'    => '04 Agu 2026',
      'title'   => 'Posko Pertolongan Pertama Pekan Olahraga Mahasiswa USM',
      'excerpt' => 'Delapan delegasi tim kesehatan bertugas selama 5 hari pertandingan untuk menangani cedera ringan, kram otot, dan evakuasi cepat atlet.',
      'body'    => 'Delapan anggota tim kesehatan bersiaga selama lima hari penyelenggaraan Pekan Olahraga Mahasiswa USM, memberikan penanganan pertama cedera olahraga dan dukungan evakuasi medis di seluruh cabang pertandingan.',
      'lokasi'  => 'Lapangan Olahraga USM · Bidang Operasional',
      'img'     => 'figma-images/node-43.png',
    ],
  ];
  // Jika ada data dari DB, override articles
  if (!$berita->isEmpty()) {
    $articles = $berita->map(fn($k) => [
      'id'      => $k->id,
      'cat'     => 'Kegiatan',
      'date'    => \Carbon\Carbon::parse($k->tanggal_mulai)->translatedFormat('d M Y'),
      'title'   => $k->nama_kegiatan,
      'excerpt' => Str::limit($k->deskripsi, 120),
      'body'    => $k->deskripsi,
      'lokasi'  => $k->lokasi ?? '—',
      'img'     => 'figma-images/node-331.png',
    ])->toArray();
  }
@endphp
<section class="bp-archive">
  <div class="bp-archive__inner">
    <div class="bp-archive__header">
      <h2 class="bp-archive__title">Arsip Berita Acara Terbaru</h2>
      <span class="bp-archive__count" id="newsCount">{{ count($articles) }} Berita Acara</span>
    </div>

    <div class="bp-archive__grid" id="newsGrid">
      @foreach($articles as $item)
      <article class="bp-card" data-category="{{ $item['cat'] }}">
        <img src="{{ asset($item['img']) }}" alt="{{ $item['title'] }}" class="bp-card__img">
        <div class="bp-card__body">
          <div class="bp-card__content">
            <div class="bp-card__meta-row">
              <span class="bp-card__date">{{ $item['date'] }}</span>
              <span class="bp-card__cat">{{ $item['cat'] }}</span>
            </div>
            <h3 class="bp-card__title">{{ $item['title'] }}</h3>
            <p class="bp-card__excerpt">{{ $item['excerpt'] }}</p>
          </div>
          <button type="button" class="bp-card__link read-article-btn" data-article-id="{{ $item['id'] }}">
            Baca Berita Acara
            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
          </button>
        </div>
      </article>
      @endforeach
    </div>

  </div>
</section>

{{-- ============================================================
     ARTICLE MODAL
     ============================================================ --}}
<div id="articleModal" hidden>
  <div class="bp-modal-backdrop">
    <div class="bp-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="bp-modal__header">
        <span class="bp-modal__meta" id="modalMeta"></span>
        <button type="button" class="bp-modal__close" id="closeModal" aria-label="Tutup">
          <svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
        </button>
      </div>
      <img id="modalImg" src="" alt="" class="bp-modal__img">
      <div class="bp-modal__body">
        <h3 class="bp-modal__title" id="modalTitle"></h3>
        <p class="bp-modal__location" id="modalLocation"></p>
        <p class="bp-modal__text" id="modalText"></p>
      </div>
    </div>
  </div>
</div>

{{-- ============================================================
     FOOTER
     ============================================================ --}}
<footer class="bp-footer">
  <div class="bp-footer__inner">
    <div>
      <div class="bp-footer__brand">
        <div class="bp-footer__logo">
          <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
        </div>
        <div>
          <div class="bp-footer__brand-name">KSR PMI Unit Universitas Semarang</div>
          <div class="bp-footer__brand-sub">Unit Kegiatan Mahasiswa Kepalangmerahan</div>
        </div>
      </div>
      <p class="bp-footer__desc">
        Wadah pengabdian mahasiswa Universitas Semarang di bidang kemanusiaan, donor darah, kesiapsiagaan bencana, dan pelayanan pertolongan pertama. Markas: Jl. Soekarno Hatta, Tlogosari Kulon, Kec. Pedurungan, Kota Semarang, Jawa Tengah 50196.
      </p>
      <div class="bp-footer__sosmed-label">Media Sosial Resmi</div>
      <div class="bp-footer__sosmed-links">
        <a href="#" class="bp-footer__sosmed-link">
          <svg viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          @ksrpmiusm
        </a>
        <a href="#" class="bp-footer__sosmed-link">
          <svg viewBox="0 0 24 24"><path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
          YouTube
        </a>
        <a href="mailto:ksrpmi@usm.ac.id" class="bp-footer__sosmed-link">
          <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          ksrpmi@usm.ac.id
        </a>
      </div>
    </div>

    <div>
      <div class="bp-footer__map-card">
        <div class="bp-footer__map-visual">
          <svg viewBox="0 0 600 208" role="img" aria-label="Peta lokasi markas KSR PMI Unit USM">
            <rect width="600" height="208" fill="#F1F5F9"/>
            <path d="M0 155 L600 120" stroke="#CBD5E1" stroke-width="14" fill="none"/>
            <path d="M180 0 L220 208" stroke="#CBD5E1" stroke-width="10" fill="none"/>
            <path d="M410 0 L380 208" stroke="#CBD5E1" stroke-width="8" fill="none"/>
            <rect x="240" y="35" width="130" height="75" rx="6" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
            <text x="305" y="68" text-anchor="middle" fill="#475569" font-family="Lato,sans-serif" font-size="11" font-weight="700">KAMPUS USM</text>
            <text x="305" y="85" text-anchor="middle" fill="#B91C1C" font-family="Lato,sans-serif" font-size="10" font-weight="700">Markas KSR PMI</text>
            <text x="115" y="143" fill="#475569" font-family="Lato,sans-serif" font-size="10">Jl. Soekarno Hatta</text>
            <circle cx="305" cy="108" r="10" fill="#B91C1C"/>
            <circle cx="305" cy="108" r="4" fill="#FFFFFF"/>
          </svg>
          <div class="bp-footer__map-pin">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Markas KSR PMI Unit USM
          </div>
        </div>
        <div class="bp-footer__map-info">
          <div>
            <div class="bp-footer__map-addr">Gedung PKM Universitas Semarang</div>
            <div class="bp-footer__map-addr-sub">Jl. Soekarno Hatta, Pedurungan, Semarang</div>
          </div>
          <a href="https://maps.google.com/?q=Universitas+Semarang" target="_blank" rel="noopener" class="bp-footer__map-btn">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Buka Google Maps
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="bp-footer__bottom">
    <span>© 2026 KSR PMI Unit Universitas Semarang. Seluruh hak cipta dilindungi.</span>
    <span>Sistem Informasi Manajemen Kepengurusan · Periode 2026/2027</span>
  </div>
</footer>

{{-- ============================================================
     SCRIPTS
     ============================================================ --}}
<script>
  // Hamburger
  document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.toggle('open');
  });

  // ---- Article data (mirror dari @php di atas) ----
  const articles = @json(array_merge(
    [array_merge($featured, ['id' => 0])],
    $articles
  ));

  // ---- Filter & Search ----
  const filterTabs  = document.querySelectorAll('.bp-filter__tab');
  const newsCards   = document.querySelectorAll('#newsGrid .bp-card');
  const searchInput = document.getElementById('newsSearch');
  const newsCount   = document.getElementById('newsCount');
  let   activeFilter = 'Semua';

  function applyFilter() {
    const q = searchInput.value.toLowerCase().trim();
    let visible = 0;
    newsCards.forEach(card => {
      const cat   = card.dataset.category || '';
      const text  = card.textContent.toLowerCase();
      const matchCat    = activeFilter === 'Semua' || cat === activeFilter;
      const matchSearch = !q || text.includes(q);
      const show = matchCat && matchSearch;
      card.hidden = !show;
      if (show) visible++;
    });
    newsCount.textContent = visible + ' Berita Acara';
  }

  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      activeFilter = tab.dataset.filter;
      filterTabs.forEach(t => t.classList.toggle('active', t === tab));
      applyFilter();
    });
  });
  searchInput.addEventListener('input', applyFilter);

  // ---- Modal ----
  const modal    = document.getElementById('articleModal');
  const modalMap = {};
  articles.forEach(a => { modalMap[String(a.id)] = a; });

  function openModal(id) {
    const a = modalMap[String(id)];
    if (!a) return;
    document.getElementById('modalMeta').textContent     = (a.cat || a.date || '') + ' · ' + (a.date || '');
    document.getElementById('modalTitle').textContent    = a.title;
    document.getElementById('modalLocation').textContent = a.lokasi || '';
    document.getElementById('modalText').textContent     = a.body || a.excerpt || '';
    document.getElementById('modalImg').src = '{{ asset('') }}' + a.img;
    document.getElementById('modalImg').alt = a.title;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
  }

  document.querySelectorAll('.read-article-btn').forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.articleId));
  });
  document.getElementById('closeModal').addEventListener('click', closeModal);
  modal.querySelector('.bp-modal-backdrop').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
