@extends('layouts.app')

@section('title', 'Daftar Buku')

@push('styles')
<style>
    .search-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 2px 16px rgba(0,0,0,0.08);
    }
    .search-card .card-header {
        border-radius: 14px 14px 0 0;
        background: linear-gradient(135deg, #1a73e8, #0d47a1);
        color: #fff;
        font-weight: 600;
        border: none;
    }
    .stat-mini {
        border-radius: 10px;
        padding: 0.9rem 1.2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border: 1px solid rgba(0,0,0,0.06);
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .stat-mini .icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .stat-mini .val {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1;
    }
    .stat-mini .lbl {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.65;
        font-weight: 600;
    }
</style>
@endpush

@section('content')

{{-- ===== Page Header ===== --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold mb-0">
        <i class="bi bi-book text-primary"></i> Daftar Buku
    </h1>
    <a href="{{ route('buku.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah Buku
    </a>
</div>

{{-- ===== Statistik Mini Cards ===== --}}
<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-mini">
            <div class="icon" style="background:#e8f0fe;color:#1a73e8;"><i class="bi bi-book-fill"></i></div>
            <div>
                <div class="val text-primary">{{ $totalBuku }}</div>
                <div class="lbl">Total Buku</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-mini">
            <div class="icon" style="background:#e6f4ea;color:#1e8e3e;"><i class="bi bi-check-circle-fill"></i></div>
            <div>
                <div class="val text-success">{{ $bukuTersedia }}</div>
                <div class="lbl">Tersedia</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-mini">
            <div class="icon" style="background:#fce8e6;color:#d93025;"><i class="bi bi-x-circle-fill"></i></div>
            <div>
                <div class="val text-danger">{{ $bukuHabis }}</div>
                <div class="lbl">Habis</div>
            </div>
        </div>
    </div>
</div>

{{-- ===== Form Search & Filter Advanced ===== --}}
<div class="card search-card mb-4">
    <div class="card-header">
        <i class="bi bi-search me-1"></i> Pencarian & Filter Advanced
    </div>
    <div class="card-body">
        <form action="{{ route('buku.search') }}" method="GET" id="form-search">
            <div class="row g-3">

                {{-- Keyword --}}
                <div class="col-md-12">
                    <label for="keyword" class="form-label fw-semibold small">
                        <i class="bi bi-search me-1"></i>Kata Kunci
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text"
                               id="keyword"
                               name="keyword"
                               class="form-control"
                               placeholder="Cari judul, pengarang, atau penerbit..."
                               value="{{ request('keyword') }}">
                        @if(request('keyword'))
                        <button type="button" class="btn btn-outline-secondary"
                                onclick="document.getElementById('keyword').value='';this.closest('form').submit();">
                            <i class="bi bi-x-lg"></i>
                        </button>
                        @endif
                    </div>
                </div>

                {{-- Filter Kategori --}}
                <div class="col-md-4">
                    <label for="kategori" class="form-label fw-semibold small">
                        <i class="bi bi-tag me-1"></i>Kategori
                    </label>
                    <select id="kategori" name="kategori" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach($kategoris as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Tahun --}}
                <div class="col-md-4">
                    <label for="tahun" class="form-label fw-semibold small">
                        <i class="bi bi-calendar3 me-1"></i>Tahun Terbit
                    </label>
                    <select id="tahun" name="tahun" class="form-select">
                        <option value="">-- Semua Tahun --</option>
                        @foreach($tahuns as $th)
                        <option value="{{ $th }}" {{ request('tahun') == $th ? 'selected' : '' }}>
                            {{ $th }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Ketersediaan --}}
                <div class="col-md-4">
                    <label for="ketersediaan" class="form-label fw-semibold small">
                        <i class="bi bi-toggles me-1"></i>Ketersediaan
                    </label>
                    <select id="ketersediaan" name="ketersediaan" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="tersedia" {{ request('ketersediaan') === 'tersedia' ? 'selected' : '' }}>
                            ✅ Tersedia
                        </option>
                        <option value="habis" {{ request('ketersediaan') === 'habis' ? 'selected' : '' }}>
                            ❌ Habis
                        </option>
                    </select>
                </div>

                {{-- Tombol Aksi --}}
                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- ===== Info Hasil Filter ===== --}}
@if(request()->hasAny(['keyword', 'kategori', 'tahun', 'ketersediaan']))
<div class="alert alert-info border-0 mb-3" style="border-radius:10px;">
    <i class="bi bi-info-circle-fill me-1"></i>
    Menampilkan <strong>{{ $bukus->count() }}</strong> hasil
    @if(request('keyword')) untuk kata kunci "<strong>{{ request('keyword') }}</strong>" @endif
    @if(request('kategori')) | Kategori: <strong>{{ request('kategori') }}</strong> @endif
    @if(request('tahun')) | Tahun: <strong>{{ request('tahun') }}</strong> @endif
    @if(request('ketersediaan')) | Status: <strong>{{ ucfirst(request('ketersediaan')) }}</strong> @endif
</div>
@endif

{{-- ===== Daftar Buku menggunakan BukuCard Component ===== --}}
@forelse ($bukus as $buku)
    <x-buku-card :buku="$buku" :show-actions="true" />
@empty
<div class="text-center py-5">
    <i class="bi bi-search text-muted" style="font-size:3.5rem;"></i>
    <h5 class="text-muted mt-3">Tidak ada buku ditemukan</h5>
    @if(request()->hasAny(['keyword', 'kategori', 'tahun', 'ketersediaan']))
    <p class="text-muted small">Coba ubah kata kunci atau filter pencarian Anda.</p>
    <a href="{{ route('buku.index') }}" class="btn btn-outline-primary mt-2">
        <i class="bi bi-arrow-clockwise"></i> Tampilkan Semua Buku
    </a>
    @else
    <p class="text-muted small">Belum ada data buku di perpustakaan.</p>
    <a href="{{ route('buku.create') }}" class="btn btn-primary mt-2">
        <i class="bi bi-plus-circle"></i> Tambah Buku Pertama
    </a>
    @endif
</div>
@endforelse

{{-- ===== Footer info count ===== --}}
@if ($bukus->count() > 0)
<div class="text-center mt-3">
    <small class="text-muted">Menampilkan {{ $bukus->count() }} buku</small>
</div>
@endif

@endsection

@push('scripts')
<script>
    // Auto-submit form ketika dropdown berubah (opsional UX enhancement)
    document.querySelectorAll('#form-search select').forEach(function(el) {
        el.addEventListener('change', function() {
            document.getElementById('form-search').submit();
        });
    });
</script>
@endpush