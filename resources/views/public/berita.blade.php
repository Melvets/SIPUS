@extends('layouts.public')

@section('title', 'Berita Acara & Dokumentasi — KSR PMI Unit USM')
@section('meta_desc', 'Arsip resmi berita acara dan dokumentasi kegiatan KSR PMI Unit Universitas Semarang.')

@push('styles')
<style>
  /* ---- Page Header ---- */
  .bp-header { background:#fff; border-bottom:1px solid var(--clr-border); }
  .bp-header__inner { max-width:var(--max-w); margin:0 auto; padding:48px 32px 32px; display:flex; flex-direction:column; gap:24px; }
  .bp-header__meta { display:flex; align-items:center; gap:10px; }
  .bp-header__meta-bar { width:32px; height:2px; background:var(--clr-red); border-radius:2px; flex-shrink:0; }
  .bp-header__meta-text { font-family:var(--font-lato); font-weight:700; font-size:11px; letter-spacing:.8px; text-transform:uppercase; color:var(--clr-red); }
  .bp-header__title { font-family:var(--font-poppins); font-weight:700; font-size:44px; line-height:52px; letter-spacing:-.5px; color:var(--clr-dark); }
  .bp-header__desc { font-family:var(--font-lato); font-size:16px; line-height:24px; color:var(--clr-muted); max-width:720px; }

  /* ---- Filter Bar ---- */
  .bp-filter { display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; padding-top:20px; border-top:1px solid var(--clr-border); }
  .bp-filter__tabs { display:flex; flex-wrap:wrap; gap:8px; }
  .bp-filter__tab { padding:8px 14px; border-radius:4px; font-family:var(--font-lato); font-weight:700; font-size:12px; cursor:pointer; border:1px solid var(--clr-border); background:var(--clr-snow); color:var(--clr-dark); transition:background .15s,border-color .15s,color .15s; }
  .bp-filter__tab:hover { border-color:var(--clr-red); color:var(--clr-red); }
  .bp-filter__tab.active { background:var(--clr-red); border-color:var(--clr-red); color:#fff; }
  .bp-search { position:relative; width:280px; }
  .bp-search__icon { position:absolute; left:10px; top:50%; transform:translateY(-50%); width:16px; height:16px; fill:var(--clr-muted); pointer-events:none; }
  .bp-search__input { width:100%; padding:9px 12px 9px 34px; border:1px solid var(--clr-border); border-radius:4px; font-family:var(--font-lato); font-size:13px; color:var(--clr-dark); background:#fff; outline:none; transition:border-color .2s; }
  .bp-search__input:focus { border-color:var(--clr-red); }
  .bp-search__input::placeholder { color:var(--clr-muted); }

  /* ---- Featured ---- */
  .bp-featured { background:var(--clr-snow); padding:40px 0; }
  .bp-featured__inner { max-width:var(--max-w); margin:0 auto; padding:0 32px; }
  .bp-featured__card { background:#fff; border:1px solid var(--clr-border); border-top:2px solid var(--clr-red); border-radius:8px; overflow:hidden; display:grid; grid-template-columns:7fr 5fr; }
  .bp-featured__img { width:100%; height:100%; min-height:280px; object-fit:cover; display:block; }
  .bp-featured__body { padding:32px; display:flex; flex-direction:column; justify-content:space-between; gap:20px; }
  .bp-featured__top { display:flex; flex-direction:column; gap:12px; }
  .bp-featured__meta-row { display:flex; align-items:center; justify-content:space-between; gap:8px; }
  .bp-featured__date { font-family:var(--font-mono); font-size:12px; font-weight:700; color:var(--clr-red); text-transform:uppercase; letter-spacing:.3px; }
  .bp-featured__badge { padding:2px 10px; background:var(--clr-green-bg); border-radius:999px; font-family:var(--font-lato); font-weight:700; font-size:11px; color:var(--clr-green); white-space:nowrap; }
  .bp-featured__title { font-family:var(--font-poppins); font-weight:700; font-size:22px; line-height:30px; color:var(--clr-dark); }
  .bp-featured__excerpt { font-family:var(--font-lato); font-size:14px; line-height:22px; color:var(--clr-muted); }
  .bp-featured__footer { display:flex; align-items:center; justify-content:space-between; gap:16px; padding-top:16px; border-top:1px solid var(--clr-border); }
  .bp-featured__location-name { font-family:var(--font-lato); font-weight:700; font-size:13px; color:var(--clr-dark); }
  .bp-featured__location-sub { font-family:var(--font-lato); font-size:12px; color:var(--clr-muted); margin-top:2px; }
  .bp-read-btn { display:inline-flex; align-items:center; gap:6px; padding:10px 18px; background:var(--clr-red); border-radius:4px; font-family:var(--font-lato); font-weight:700; font-size:13px; color:#fff; cursor:pointer; border:none; transition:background .2s; white-space:nowrap; flex-shrink:0; }
  .bp-read-btn:hover { background:var(--clr-red-dk); }
  .bp-read-btn svg { width:16px; height:16px; fill:#fff; }
  .bp-featured__empty { text-align:center; padding:48px 0; color:var(--clr-muted); font-family:var(--font-lato); font-size:14px; }

  /* ---- Archive Grid ---- */
  .bp-archive { background:var(--clr-snow); padding:0 0 56px; }
  .bp-archive__inner { max-width:var(--max-w); margin:0 auto; padding:0 32px; }
  .bp-archive__header { display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:24px; }
  .bp-archive__title { font-family:var(--font-poppins); font-weight:700; font-size:20px; color:var(--clr-dark); }
  .bp-archive__count { font-family:var(--font-mono); font-size:13px; color:var(--clr-muted); }
  .bp-archive__grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; min-height:80px; }

  /* ---- Pagination ---- */
  .bp-pagination { display:flex; align-items:center; justify-content:center; gap:6px; padding-top:40px; flex-wrap:wrap; }
  .bp-pagination__btn { min-width:36px; height:36px; padding:0 10px; border-radius:4px; border:1px solid var(--clr-border); background:var(--clr-snow); font-family:var(--font-lato); font-weight:700; font-size:13px; color:var(--clr-dark); cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:4px; transition:background .15s,border-color .15s,color .15s; }
  .bp-pagination__btn:hover:not(:disabled) { border-color:var(--clr-red); color:var(--clr-red); }
  .bp-pagination__btn.active { background:var(--clr-red); border-color:var(--clr-red); color:#fff; }
  .bp-pagination__btn:disabled { opacity:.4; cursor:default; }
  .bp-pagination__btn svg { width:16px; height:16px; fill:currentColor; flex-shrink:0; }
  .bp-pagination__ellipsis { font-family:var(--font-lato); font-size:13px; color:var(--clr-muted); padding:0 4px; }

  /* ---- News Card ---- */
  .bp-card { background:#fff; border:1px solid var(--clr-border); border-radius:8px; overflow:hidden; display:flex; flex-direction:column; transition:box-shadow .2s,border-color .2s; }
  .bp-card:hover { box-shadow:0 4px 20px rgba(185,28,28,.1); border-color:var(--clr-red); }
  .bp-card__img { width:100%; height:192px; object-fit:cover; display:block; }
  .bp-card__body { padding:20px; display:flex; flex-direction:column; justify-content:space-between; gap:16px; flex:1; }
  .bp-card__content { display:flex; flex-direction:column; gap:8px; }
  .bp-card__meta-row { display:flex; align-items:center; justify-content:space-between; gap:8px; }
  .bp-card__date { font-family:var(--font-mono); font-size:12px; font-weight:700; color:var(--clr-red); }
  .bp-card__cat { padding:2px 8px; background:var(--clr-snow); border-radius:4px; font-family:var(--font-lato); font-weight:700; font-size:11px; color:var(--clr-muted); border:1px solid var(--clr-border); white-space:nowrap; }
  .bp-card__title { font-family:var(--font-poppins); font-weight:700; font-size:15px; line-height:22px; color:var(--clr-dark); }
  .bp-card__excerpt { font-family:var(--font-lato); font-size:13px; line-height:20px; color:var(--clr-muted); }
  .bp-card__link { display:inline-flex; align-items:center; gap:4px; font-family:var(--font-lato); font-weight:700; font-size:13px; color:var(--clr-red); cursor:pointer; background:none; border:none; padding:0; transition:text-decoration .1s; }
  .bp-card__link:hover { text-decoration:underline; }
  .bp-card__link svg { width:16px; height:16px; fill:var(--clr-red); }

  /* ---- Modal ---- */
  .bp-modal-backdrop { position:fixed; inset:0; z-index:50; background:rgba(15,23,42,.6); display:flex; align-items:center; justify-content:center; padding:16px; }
  .bp-modal { background:#fff; border:1px solid var(--clr-border); border-radius:8px; max-width:640px; width:100%; overflow:hidden; max-height:90vh; display:flex; flex-direction:column; }
  .bp-modal__header { display:flex; align-items:center; justify-content:space-between; padding:16px 24px; border-bottom:1px solid var(--clr-border); flex-shrink:0; }
  .bp-modal__meta { font-family:var(--font-mono); font-size:12px; color:var(--clr-red); text-transform:uppercase; letter-spacing:.3px; }
  .bp-modal__close { width:32px; height:32px; border-radius:4px; display:flex; align-items:center; justify-content:center; border:none; background:none; cursor:pointer; transition:background .15s; }
  .bp-modal__close:hover { background:var(--clr-snow); }
  .bp-modal__close svg { width:20px; height:20px; fill:var(--clr-muted); }
  .bp-modal__img { width:100%; height:220px; object-fit:cover; display:block; flex-shrink:0; }
  .bp-modal__body { padding:24px; overflow-y:auto; display:flex; flex-direction:column; gap:10px; }
  .bp-modal__title { font-family:var(--font-poppins); font-weight:700; font-size:20px; line-height:28px; color:var(--clr-dark); }
  .bp-modal__location { font-family:var(--font-lato); font-size:13px; color:var(--clr-muted); }
  .bp-modal__text { font-family:var(--font-lato); font-size:14px; line-height:22px; color:var(--clr-dark); }

  /* ---- Responsive ---- */
  @media (max-width:1024px) {
    .bp-featured__card { grid-template-columns:1fr; }
    .bp-featured__img  { height:240px; min-height:unset; }
    .bp-archive__grid  { grid-template-columns:repeat(2,1fr); }
    .bp-header__title  { font-size:32px; line-height:42px; }
  }
  @media (max-width:768px) {
    .bp-header__inner   { padding:32px 16px 24px; }
    .bp-header__title   { font-size:26px; line-height:34px; }
    .bp-featured__inner { padding:0 16px; }
    .bp-featured__body  { padding:20px; }
    .bp-archive__inner  { padding:0 16px; }
    .bp-archive__grid   { grid-template-columns:1fr; }
    .bp-search          { width:100%; }
  }
</style>
@endpush

@section('content')

{{-- PAGE HEADER & FILTER --}}
<section class="bp-header">
  <div class="bp-header__inner">
    <div>
      <div class="bp-header__meta">
        <div class="bp-header__meta-bar"></div>
        <span class="bp-header__meta-text">Publikasi &amp; Dokumentasi</span>
      </div>
      <h1 class="bp-header__title" style="margin-top:12px;">Berita Acara &amp; Dokumentasi</h1>
      <p class="bp-header__desc" style="margin-top:8px;">
        Arsip resmi laporan pelaksanaan kegiatan, donor darah, pelatihan, dan penugasan siaga medis KSR PMI Unit Universitas Semarang.
      </p>
    </div>
    <div class="bp-filter">
      <div class="bp-filter__tabs" id="filterTabs">
        <button class="bp-filter__tab active" data-filter="Semua">Semua</button>
        <button class="bp-filter__tab" data-filter="Donor Darah">Donor Darah</button>
        <button class="bp-filter__tab" data-filter="Pelatihan dan Pendidikan">Pelatihan &amp; Pendidikan</button>
        <button class="bp-filter__tab" data-filter="Program Kerja">Program Kerja</button>
        <button class="bp-filter__tab" data-filter="Tim Kesehatan">Tim Kesehatan</button>
      </div>
      <div class="bp-search">
        <svg class="bp-search__icon" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input id="newsSearch" type="search" class="bp-search__input" placeholder="Cari judul atau lokasi kegiatan...">
      </div>
    </div>
  </div>
</section>

{{-- FEATURED ARTICLE — diisi sepenuhnya oleh JS --}}
<section class="bp-featured" id="featuredSection">
  <div class="bp-featured__inner" id="featuredWrap">
    {{-- Diisi JS --}}
  </div>
</section>

{{-- ARCHIVE GRID --}}
<section class="bp-archive">
  <div class="bp-archive__inner">
    <div class="bp-archive__header">
      <h2 class="bp-archive__title" id="archiveTitle">Berita Lainnya</h2>
      <span class="bp-archive__count" id="newsCount"></span>
    </div>
    <div class="bp-archive__grid" id="newsGrid"></div>
    <div id="newsPagination" class="bp-pagination"></div>
  </div>
</section>

{{-- ARTICLE MODAL --}}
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

@endsection

@push('scripts')
<script>
(function () {
  /* ============================================================
     DATA — artikel sudah diurutkan terbaru dulu dari controller
  ============================================================ */
  const BASE_IMG   = '{{ asset('figma-images/node-331.png') }}';
  const articles   = @json($articlesJson);

  /* ============================================================
     STATE
  ============================================================ */
  const PER_PAGE     = 9;
  const searchInput  = document.getElementById('newsSearch');
  const newsCount    = document.getElementById('newsCount');
  const archiveTitle = document.getElementById('archiveTitle');
  const paginationEl = document.getElementById('newsPagination');
  const featuredWrap = document.getElementById('featuredWrap');
  const newsGrid     = document.getElementById('newsGrid');
  let activeFilter   = 'Semua';
  let currentPage    = 1;

  /* ============================================================
     FILTER HELPER
  ============================================================ */
  function getMatched() {
    const q = searchInput.value.toLowerCase().trim();
    return articles.filter(a => {
      const matchSearch = !q || a.title_lower.includes(q) || a.lokasi_lower.includes(q);
      const matchFilter = activeFilter === 'Semua' || a.kategori === activeFilter;
      return matchSearch && matchFilter;
    });
  }

  /* ============================================================
     RENDER FEATURED
     Ambil item pertama (terbaru) dari hasil yang cocok
  ============================================================ */
  function renderFeatured(matched) {
    if (matched.length === 0) {
      featuredWrap.innerHTML =
        '<div class="bp-featured__empty">Tidak ada berita yang cocok dengan filter ini.</div>';
      return;
    }

    const a = matched[0];
    featuredWrap.innerHTML = `
      <article class="bp-featured__card">
        <img src="${BASE_IMG}" alt="${escHtml(a.title)}" class="bp-featured__img">
        <div class="bp-featured__body">
          <div class="bp-featured__top">
            <div class="bp-featured__meta-row">
              <span class="bp-featured__date">Berita Terbaru &middot; ${escHtml(a.date)}</span>
              <span class="bp-featured__badge">${escHtml(a.kategori)}</span>
            </div>
            <h2 class="bp-featured__title">${escHtml(a.title)}</h2>
            <p class="bp-featured__excerpt">${escHtml(a.excerpt)}</p>
          </div>
          <div class="bp-featured__footer">
            <div>
              <div class="bp-featured__location-name">${escHtml(a.lokasi)}</div>
              <div class="bp-featured__location-sub">${escHtml(a.date_long)}</div>
            </div>
            <button type="button" class="bp-read-btn" data-id="${a.id}">
              Baca Laporan
              <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
            </button>
          </div>
        </div>
      </article>`;

    featuredWrap.querySelector('.bp-read-btn')
      .addEventListener('click', () => openModal(a.id));
  }

  /* ============================================================
     RENDER GRID  (item ke-1 dst, featured tidak masuk grid)
  ============================================================ */
  function renderGrid(matched) {
    const rest  = matched.slice(1);           // featured sudah di atas
    const total = rest.length;
    const pages = Math.max(1, Math.ceil(total / PER_PAGE));
    if (currentPage > pages) currentPage = pages;

    const start = (currentPage - 1) * PER_PAGE;
    const page  = rest.slice(start, start + PER_PAGE);

    newsCount.textContent  = total + ' Berita';
    archiveTitle.textContent = total > 0 ? 'Berita Lainnya' : 'Berita';

    if (total === 0) {
      newsGrid.innerHTML =
        '<div style="grid-column:1/-1;text-align:center;padding:64px 0;">' +
        '<p style="font-family:var(--font-lato);font-size:14px;color:var(--clr-muted);">Tidak ada berita lain.</p></div>';
      paginationEl.innerHTML = '';
      return;
    }

    newsGrid.innerHTML = page.map(a => `
      <article class="bp-card">
        <img src="${BASE_IMG}" alt="${escHtml(a.title)}" class="bp-card__img">
        <div class="bp-card__body">
          <div class="bp-card__content">
            <div class="bp-card__meta-row">
              <span class="bp-card__date">${escHtml(a.date)}</span>
              <span class="bp-card__cat">${escHtml(a.kategori)}</span>
            </div>
            <h3 class="bp-card__title">${escHtml(a.title)}</h3>
            <p class="bp-card__excerpt">${escHtml(a.excerpt)}</p>
          </div>
          <button type="button" class="bp-card__link" data-id="${a.id}">
            Baca Berita Acara
            <svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>
          </button>
        </div>
      </article>`).join('');

    newsGrid.querySelectorAll('[data-id]').forEach(btn =>
      btn.addEventListener('click', () => openModal(btn.dataset.id)));

    renderPagination(pages);
  }

  /* ============================================================
     MASTER RENDER
  ============================================================ */
  function render() {
    const matched = getMatched();
    renderFeatured(matched);
    renderGrid(matched);
  }

  /* ============================================================
     PAGINATION
  ============================================================ */
  function renderPagination(pages) {
    paginationEl.innerHTML = '';
    if (pages <= 1) return;

    const chevL = '<svg viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>';
    const chevR = '<svg viewBox="0 0 24 24"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>';

    const mkBtn = (html, label, disabled, onClick, active) => {
      const b = document.createElement('button');
      b.className = 'bp-pagination__btn' + (active ? ' active' : '');
      b.innerHTML = html;
      b.setAttribute('aria-label', label);
      b.disabled  = !!disabled;
      if (!disabled) b.addEventListener('click', onClick);
      return b;
    };

    paginationEl.appendChild(
      mkBtn(chevL, 'Halaman sebelumnya', currentPage === 1,
        () => { currentPage--; render(); scrollToGrid(); }));

    buildPageRange(currentPage, pages).forEach(p => {
      if (p === '…') {
        const s = document.createElement('span');
        s.className = 'bp-pagination__ellipsis';
        s.textContent = '…';
        paginationEl.appendChild(s);
      } else {
        paginationEl.appendChild(
          mkBtn(p, 'Halaman ' + p, false,
            () => { currentPage = p; render(); scrollToGrid(); },
            p === currentPage));
      }
    });

    paginationEl.appendChild(
      mkBtn(chevR, 'Halaman berikutnya', currentPage === pages,
        () => { currentPage++; render(); scrollToGrid(); }));
  }

  function buildPageRange(cur, total) {
    if (total <= 7) return Array.from({length: total}, (_, i) => i + 1);
    const s = new Set([1, total, cur]);
    if (cur > 1) s.add(cur - 1);
    if (cur < total) s.add(cur + 1);
    const sorted = Array.from(s).sort((a, b) => a - b);
    const out = []; let prev = 0;
    for (const p of sorted) {
      if (p - prev > 1) out.push('…');
      out.push(p); prev = p;
    }
    return out;
  }

  function scrollToGrid() {
    document.querySelector('.bp-archive')
      .scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  /* ============================================================
     EVENT LISTENERS
  ============================================================ */
  document.querySelectorAll('.bp-filter__tab').forEach(tab => {
    tab.addEventListener('click', () => {
      activeFilter = tab.dataset.filter;
      currentPage  = 1;
      document.querySelectorAll('.bp-filter__tab')
        .forEach(t => t.classList.toggle('active', t === tab));
      render();
    });
  });

  searchInput.addEventListener('input', () => { currentPage = 1; render(); });

  /* ============================================================
     MODAL
  ============================================================ */
  const modal    = document.getElementById('articleModal');
  const modalMap = Object.fromEntries(articles.map(a => [String(a.id), a]));

  function openModal(id) {
    const a = modalMap[String(id)];
    if (!a) return;
    document.getElementById('modalMeta').textContent     = a.date || '';
    document.getElementById('modalTitle').textContent    = a.title;
    document.getElementById('modalLocation').textContent = a.lokasi || '';
    document.getElementById('modalText').textContent     = a.body  || a.excerpt || '';
    document.getElementById('modalImg').src = BASE_IMG;
    document.getElementById('modalImg').alt = a.title;
    modal.hidden = false;
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.hidden = true;
    document.body.style.overflow = '';
  }

  document.getElementById('closeModal').addEventListener('click', closeModal);
  modal.querySelector('.bp-modal-backdrop').addEventListener('click', e => {
    if (e.target === e.currentTarget) closeModal();
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

  /* ============================================================
     UTILS
  ============================================================ */
  function escHtml(str) {
    return String(str ?? '')
      .replace(/&/g,'&amp;').replace(/</g,'&lt;')
      .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  /* ============================================================
     INIT
  ============================================================ */
  render();
})();
</script>
@endpush
