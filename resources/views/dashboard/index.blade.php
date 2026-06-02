@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    /* ===== Dashboard Styles ===== */
    .stat-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.14);
    }
    .stat-card .card-body {
        padding: 1.5rem;
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
    }
    .stat-number {
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1;
    }
    .stat-label {
        font-size: 0.82rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        opacity: 0.7;
    }

    /* Dashboard header gradient */
    .dashboard-header {
        background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%);
        border-radius: 16px;
        color: #fff;
        padding: 2rem 2.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(26,115,232,0.25);
    }
    .dashboard-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.3rem;
    }
    .dashboard-header p {
        opacity: 0.85;
        margin-bottom: 0;
    }

    /* Section title */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #374151;
        border-left: 4px solid #1a73e8;
        padding-left: 0.75rem;
        margin-bottom: 1rem;
    }

    /* Recent cards */
    .recent-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    }
    .recent-card .card-header {
        border-radius: 14px 14px 0 0;
        border-bottom: 1px solid rgba(0,0,0,0.06);
        padding: 1rem 1.25rem;
        font-weight: 600;
    }
    .recent-card .list-group-item {
        border: none;
        border-bottom: 1px solid rgba(0,0,0,0.05);
        padding: 0.85rem 1.25rem;
        transition: background 0.15s;
    }
    .recent-card .list-group-item:hover {
        background: #f0f6ff;
    }
    .recent-card .list-group-item:last-child {
        border-bottom: none;
    }

    /* Quick links */
    .quick-link-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.07);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .quick-link-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 24px rgba(0,0,0,0.13);
        color: inherit;
    }
    .quick-link-card .ql-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin: 0 auto 0.75rem;
    }

    /* Buku icon color helpers */
    .bg-blue-soft   { background: #e8f0fe; color: #1a73e8; }
    .bg-green-soft  { background: #e6f4ea; color: #1e8e3e; }
    .bg-red-soft    { background: #fce8e6; color: #d93025; }
    .bg-orange-soft { background: #fef3e2; color: #e37400; }
    .bg-purple-soft { background: #f3e8fd; color: #8430ce; }
</style>
@endpush

@section('content')

{{-- ===== Dashboard Header ===== --}}
<div class="dashboard-header">
    <div class="row align-items-center">
        <div class="col">
            <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard Perpustakaan</h1>
            <p>Selamat datang! Berikut ringkasan statistik perpustakaan Anda hari ini.</p>
        </div>
        <div class="col-auto d-none d-md-block">
            <i class="bi bi-book-fill" style="font-size:5rem; opacity:0.18;"></i>
        </div>
    </div>
</div>

{{-- ===== Statistik Buku ===== --}}
<p class="section-title"><i class="bi bi-book me-1"></i> Statistik Buku</p>
<div class="row g-3 mb-4">
    {{-- Total Buku --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-blue-soft">
                    <i class="bi bi-book-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Total Buku</div>
                    <div class="stat-number text-primary">{{ $totalBuku }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Tersedia --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-green-soft">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Buku Tersedia</div>
                    <div class="stat-number text-success">{{ $bukuTersedia }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buku Habis --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-red-soft">
                    <i class="bi bi-x-circle-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Buku Habis</div>
                    <div class="stat-number text-danger">{{ $bukuHabis }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Statistik Anggota ===== --}}
<p class="section-title"><i class="bi bi-people me-1"></i> Statistik Anggota</p>
<div class="row g-3 mb-4">
    {{-- Total Anggota --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-purple-soft">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Total Anggota</div>
                    <div class="stat-number" style="color:#8430ce;">{{ $totalAnggota }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Anggota Aktif --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-green-soft">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Anggota Aktif</div>
                    <div class="stat-number text-success">{{ $anggotaAktif }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Anggota Nonaktif --}}
    <div class="col-sm-6 col-md-4">
        <div class="card stat-card">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-orange-soft">
                    <i class="bi bi-person-dash-fill"></i>
                </div>
                <div>
                    <div class="stat-label text-muted">Anggota Nonaktif</div>
                    <div class="stat-number text-warning">{{ $anggotaNonaktif }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== List Terbaru + Quick Links ===== --}}
<div class="row g-4 mb-4">

    {{-- 5 Buku Terbaru --}}
    <div class="col-lg-4">
        <div class="card recent-card h-100">
            <div class="card-header bg-white">
                <i class="bi bi-book text-primary me-1"></i>
                5 Buku Terbaru
                <a href="{{ route('buku.index') }}" class="btn btn-sm btn-outline-primary float-end py-0">Lihat Semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($bukuTerbaru as $buku)
                <li class="list-group-item">
                    <div class="d-flex align-items-start gap-2">
                        <div class="bg-blue-soft rounded p-2 flex-shrink-0">
                            <i class="bi bi-book-fill" style="font-size:1.1rem;"></i>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-semibold text-truncate" style="max-width:160px;" title="{{ $buku->judul }}">
                                <a href="{{ route('buku.show', $buku->id) }}" class="text-decoration-none text-dark">
                                    {{ $buku->judul }}
                                </a>
                            </div>
                            <div class="text-muted small">{{ $buku->pengarang }}</div>
                            <div class="d-flex gap-1 mt-1">
                                <span class="badge bg-light text-secondary border">{{ $buku->kategori }}</span>
                                @if($buku->stok > 0)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Habis</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <small class="text-primary fw-semibold">{{ $buku->harga_format }}</small>
                        </div>
                    </div>
                </li>
                @empty
                <li class="list-group-item text-muted text-center py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <p class="mb-0 mt-1 small">Belum ada data buku</p>
                </li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- 5 Anggota Terbaru --}}
    <div class="col-lg-4">
        <div class="card recent-card h-100">
            <div class="card-header bg-white">
                <i class="bi bi-people text-success me-1"></i>
                5 Anggota Terbaru
                <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-outline-success float-end py-0">Lihat Semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($anggotaTerbaru as $anggota)
                <li class="list-group-item">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-purple-soft rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:38px;height:38px;font-size:1rem;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div class="flex-grow-1 min-width-0">
                            <div class="fw-semibold text-truncate" style="max-width:160px;" title="{{ $anggota->nama }}">
                                <a href="{{ route('anggota.show', $anggota->id) }}" class="text-decoration-none text-dark">
                                    {{ $anggota->nama }}
                                </a>
                            </div>
                            <div class="text-muted small">{{ $anggota->email }}</div>
                        </div>
                        <div class="flex-shrink-0">
                            {!! $anggota->status_badge !!}
                        </div>
                    </div>
                </li>
                @empty
                <li class="list-group-item text-muted text-center py-4">
                    <i class="bi bi-inbox" style="font-size:2rem;"></i>
                    <p class="mb-0 mt-1 small">Belum ada data anggota</p>
                </li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="col-lg-4">
        <div class="card recent-card h-100">
            <div class="card-header bg-white">
                <i class="bi bi-lightning-charge-fill text-warning me-1"></i>
                Quick Links
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('buku.index') }}" class="quick-link-card card text-center p-3">
                            <div class="ql-icon bg-blue-soft">
                                <i class="bi bi-book-fill"></i>
                            </div>
                            <div class="fw-semibold small">Daftar Buku</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('buku.create') }}" class="quick-link-card card text-center p-3">
                            <div class="ql-icon bg-green-soft">
                                <i class="bi bi-plus-circle-fill"></i>
                            </div>
                            <div class="fw-semibold small">Tambah Buku</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('anggota.index') }}" class="quick-link-card card text-center p-3">
                            <div class="ql-icon bg-purple-soft">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div class="fw-semibold small">Daftar Anggota</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('anggota.create') }}" class="quick-link-card card text-center p-3">
                            <div class="ql-icon bg-orange-soft">
                                <i class="bi bi-person-plus-fill"></i>
                            </div>
                            <div class="fw-semibold small">Tambah Anggota</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('buku.search') }}" class="quick-link-card card text-center p-3">
                            <div class="ql-icon bg-red-soft">
                                <i class="bi bi-search"></i>
                            </div>
                            <div class="fw-semibold small">Cari Buku</div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="quick-link-card card text-center p-3">
                            <div class="ql-icon" style="background:#e8f5e9;color:#2e7d32;">
                                <i class="bi bi-arrow-left-right"></i>
                            </div>
                            <div class="fw-semibold small">Transaksi</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
