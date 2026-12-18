<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIPUS') — KSR PMI Unit USM</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --pmi-red: #cc0000; --pmi-dark: #8b0000; }
        body { background: #f5f6fa; font-size: 0.92rem; }
        .sidebar { width: 240px; min-height: 100vh; background: linear-gradient(180deg, var(--pmi-dark) 0%, var(--pmi-red) 100%); }
        .sidebar .nav-link { color: rgba(255,255,255,.8); border-radius: 6px; margin: 2px 8px; padding: 8px 12px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.18); color: #fff; }
        .sidebar .nav-link i { width: 20px; }
        .sidebar-brand { background: rgba(0,0,0,.2); }
        .topbar { background: #fff; border-bottom: 1px solid #e3e6f0; }
        .content-area { flex: 1; overflow-x: hidden; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); border-radius: 10px; }
        .stat-card { border-left: 4px solid var(--pmi-red); }
        .badge-role { font-size: .7rem; }
        @media (max-width: 768px) { .sidebar { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="sidebar d-flex flex-column p-0">
        <div class="sidebar-brand p-3 text-center">
            <div class="text-white fw-bold fs-6">🩸 KSR PMI</div>
            <div class="text-white-50" style="font-size:.75rem">Unit USM</div>
        </div>
        <nav class="nav flex-column py-2 flex-grow-1">
            <a href="{{ route('dashboard') }}" class="nav-link @if(request()->routeIs('dashboard')) active @endif">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @if(auth()->user()->isKomandanWakil())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Komandan</div>
            <a href="{{ route('verifikasi-tim-kesehatan.index') }}" class="nav-link @if(request()->routeIs('verifikasi-tim-kesehatan.*')) active @endif">
                <i class="bi bi-clipboard2-pulse"></i> Verifikasi Tim Kes.
            </a>
            <a href="{{ route('kegiatan.index') }}" class="nav-link" onclick="return false;" style="pointer-events:none;opacity:.6">
                <i class="bi bi-check2-square"></i> Validasi Kegiatan
            </a>
            <a href="{{ route('users.index') }}" class="nav-link @if(request()->routeIs('users.*')) active @endif">
                <i class="bi bi-people"></i> Kelola Pengguna
            </a>
            @endif

            @if(auth()->user()->isOperasional())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Operasional</div>
            <a href="{{ route('anggota.index') }}" class="nav-link @if(request()->routeIs('anggota.*')) active @endif">
                <i class="bi bi-person-badge"></i> Data Anggota
            </a>
            <a href="{{ route('pelatihan.index') }}" class="nav-link @if(request()->routeIs('pelatihan.*')) active @endif">
                <i class="bi bi-journal-text"></i> Pelatihan
            </a>
            <a href="{{ route('delegasi-kesehatan.index') }}" class="nav-link @if(request()->routeIs('delegasi-kesehatan.*')) active @endif">
                <i class="bi bi-person-check"></i> Delegasi Kesehatan
            </a>
            @endif

            @if(auth()->user()->isSekretaris())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Sekretaris</div>
            <a href="{{ route('surat.index') }}" class="nav-link @if(request()->routeIs('surat.*')) active @endif">
                <i class="bi bi-envelope-paper"></i> Arsip Surat
            </a>
            <a href="{{ route('dokumen-kegiatan.index') }}" class="nav-link @if(request()->routeIs('dokumen-kegiatan.*')) active @endif">
                <i class="bi bi-file-earmark-text"></i> Dokumen Kegiatan
            </a>
            @endif

            @if(auth()->user()->isBendahara())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Bendahara</div>
            <a href="{{ route('transaksi-dana.index') }}" class="nav-link @if(request()->routeIs('transaksi-dana.*')) active @endif">
                <i class="bi bi-cash-stack"></i> Transaksi Dana
            </a>
            @endif

            @if(auth()->user()->isKegiatan())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Kegiatan</div>
            <a href="{{ route('kegiatan.index') }}" class="nav-link @if(request()->routeIs('kegiatan.*')) active @endif">
                <i class="bi bi-calendar-event"></i> Daftar Kegiatan
            </a>
            @endif

            @if(auth()->user()->isLogistik())
            <div class="text-white-50 px-3 mt-3 mb-1" style="font-size:.7rem;text-transform:uppercase;">Logistik</div>
            <a href="{{ route('barang-aset.index') }}" class="nav-link @if(request()->routeIs('barang-aset.*')) active @endif">
                <i class="bi bi-box-seam"></i> Barang & Aset
            </a>
            <a href="{{ route('transaksi-barang.index') }}" class="nav-link @if(request()->routeIs('transaksi-barang.*')) active @endif">
                <i class="bi bi-arrow-left-right"></i> Mutasi Barang
            </a>
            <a href="{{ route('peminjaman-barang.index') }}" class="nav-link @if(request()->routeIs('peminjaman-barang.*')) active @endif">
                <i class="bi bi-hand-index-thumb"></i> Peminjaman
            </a>
            @endif
        </nav>
        <div class="p-3 border-top border-white border-opacity-25">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Main --}}
    <div class="content-area d-flex flex-column">
        {{-- Topbar --}}
        <div class="topbar d-flex align-items-center px-4 py-2 gap-3">
            <div class="me-auto">
                <span class="fw-semibold text-dark">@yield('page-title', 'Dashboard')</span>
            </div>
            <span class="badge bg-danger badge-role">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</span>
            <span class="text-muted">{{ auth()->user()->name }}</span>
        </div>

        {{-- Content --}}
        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error') || $errors->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') ?? $errors->first('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any() && !$errors->has('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
