{{-- resources/views/admin/books/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Buku')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kelola Buku</li>
@endsection

@section('content')
{{-- Header dengan Background Gradien --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-book-half"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-book-fill text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Manajemen Koleksi</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.8rem;">Kelola Buku</h1>
                <p class="text-white-50 mb-0">Kelola, edit, dan tambahkan koleksi buku perpustakaan digital Anda</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold shadow-sm" style="color: #2C4A6E;">
                <i class="bi bi-plus-lg me-2"></i> Tambah Buku Baru
            </a>
        </div>
    </div>
</div>

{{-- Search Section --}}
<div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.books.index') }}">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 bg-light rounded-4 ps-0" 
                               style="padding: 12px 0;"
                               placeholder="Cari judul, penulis, atau penerbit..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        @if(request('search'))
                            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary rounded-4 w-100" style="padding: 12px;">
                                <i class="bi bi-x-circle me-1"></i> Reset
                            </a>
                        @endif
                        <button type="submit" class="btn rounded-4 w-100" style="background: linear-gradient(135deg, #5C9BD5, #7EB3D6); color: white; padding: 12px;">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Statistik Ringkas dari Data Buku --}}
@php
    $totalBooks = $books->total();
    $availableStock = $books->sum('stock');
    $lowStock = $books->filter(function($book) { return $book->stock > 0 && $book->stock <= 5; })->count();
    $outOfStock = $books->filter(function($book) { return $book->stock == 0; })->count();
@endphp

<div class="row g-4 mb-5">
    <div class="col-md-3 col-6">
        <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #EFF5FA, #FFFFFF);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(92, 155, 213, 0.15);">
                        <i class="bi bi-collection fs-4" style="color: #5C9BD5;"></i>
                    </div>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill">Total</span>
                </div>
                <h2 class="fw-bold mb-0" style="color: #2C4A6E; font-size: 2rem;">{{ number_format($totalBooks) }}</h2>
                <p class="text-muted small mb-0">Total Judul Buku</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #E8F5E9, #FFFFFF);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(46, 125, 50, 0.15);">
                        <i class="bi bi-check-circle fs-4" style="color: #2E7D32;"></i>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">Stok</span>
                </div>
                <h2 class="fw-bold mb-0" style="color: #2E7D32; font-size: 2rem;">{{ number_format($availableStock) }}</h2>
                <p class="text-muted small mb-0">Total Stok Buku</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #FFF3E0, #FFFFFF);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(245, 158, 11, 0.15);">
                        <i class="bi bi-exclamation-triangle fs-4" style="color: #F59E0B;"></i>
                    </div>
                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill">Terbatas</span>
                </div>
                <h2 class="fw-bold mb-0" style="color: #F59E0B; font-size: 2rem;">{{ number_format($lowStock) }}</h2>
                <p class="text-muted small mb-0">Stok Terbatas (≤5)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0 h-100" style="border-radius: 20px; background: linear-gradient(135deg, #FCE4EC, #FFFFFF);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(198, 40, 40, 0.15);">
                        <i class="bi bi-x-circle fs-4" style="color: #C62828;"></i>
                    </div>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">Habis</span>
                </div>
                <h2 class="fw-bold mb-0" style="color: #C62828; font-size: 2rem;">{{ number_format($outOfStock) }}</h2>
                <p class="text-muted small mb-0">Stok Habis</p>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Buku --}}
<div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: #2C4A6E;">
                    <i class="bi bi-grid-3x3-gap-fill me-2" style="color: #5C9BD5;"></i>
                    Daftar Koleksi Buku
                </h5>
                <p class="small text-muted mb-0">Menampilkan {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} dari {{ $books->total() }} buku</p>
            </div>
            <div class="d-flex gap-2">
                <select class="form-select form-select-sm rounded-4" style="width: 120px; border-color: #E2EDF2;" id="perPageSelect">
                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background: #F8FBFE; border-bottom: 2px solid #E2EDF2;">
                        <th class="px-4 py-3" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">#</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">COVER</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">JUDUL & PENULIS</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">PENERBIT</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TAHUN</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STOK</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                        <th class="text-center" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr style="border-bottom: 1px solid #E2EDF2;">
                        <td class="px-4 py-3">
                            <span class="text-muted" style="font-size: 0.85rem;">{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</span>
                        </td>
                        <td class="py-3">
                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
                                 width="50" height="65" class="rounded-3 shadow-sm" style="object-fit: cover; border: 1px solid #E2EDF2;">
                        </td>
                        <td class="py-3">
                            <div class="fw-semibold" style="color: #2C4A6E; font-size: 0.95rem;">{{ Str::limit($book->title, 45) }}</div>
                            <div class="small mt-1" style="color: #5A7A9A;">
                                <i class="bi bi-person-circle me-1"></i> {{ $book->author }}
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="small" style="color: #2C4A6E;">{{ $book->publisher }}</span>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-1">{{ $book->year }}</span>
                        </td>
                        <td class="py-3">
                            <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->stock }}</span>
                        </td>
                        <td class="py-3">
                            @if($book->stock > 5)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #10B981, #34D399); color: white;">
                                    <i class="bi bi-check-circle me-1"></i> Tersedia
                                </span>
                            @elseif($book->stock > 0)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #F59E0B, #F97316); color: white;">
                                    <i class="bi bi-exclamation-triangle me-1"></i> Terbatas
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #EF4444, #F87171); color: white;">
                                    <i class="bi bi-x-circle me-1"></i> Habis
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            <div class="dropdown">
                                <button class="btn btn-sm rounded-3" style="background: #F8FBFE; width: 32px; height: 32px; padding: 0;" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.books.show', $book) }}">
                                            <i class="bi bi-eye me-2 text-primary"></i> Detail
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.books.edit', $book) }}">
                                            <i class="bi bi-pencil me-2 text-warning"></i> Edit
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Yakin hapus buku ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item py-2 text-danger">
                                                <i class="bi bi-trash me-2"></i> Hapus
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: rgba(92, 155, 213, 0.1);">
                                    <i class="bi bi-inbox fs-1" style="color: #7EB3D6;"></i>
                                </div>
                                <h6 class="fw-semibold" style="color: #2C4A6E;">Belum Ada Buku</h6>
                                <p class="small text-muted">Mulai tambahkan koleksi buku pertama Anda</p>
                                <a href="{{ route('admin.books.create') }}" class="btn btn-sm rounded-pill mt-2" style="background: #5C9BD5; color: white;">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($books->hasPages())
    <div class="card-footer bg-transparent border-0 pt-3 pb-4 px-4">
        <div class="d-flex justify-content-center">
            {{ $books->appends(request()->query())->onEachSide(1)->links() }}
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    .pagination {
        margin-bottom: 0;
        gap: 4px;
    }
    .pagination .page-link {
        border: none;
        border-radius: 12px !important;
        padding: 8px 14px;
        color: #2C4A6E;
        background: #F8FBFE;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .pagination .page-link:hover {
        background: rgba(92, 155, 213, 0.1);
        color: #5C9BD5;
        transform: translateY(-2px);
    }
    .pagination .active .page-link {
        background: linear-gradient(135deg, #5C9BD5, #7EB3D6);
        color: white;
        box-shadow: 0 4px 12px rgba(92, 155, 213, 0.3);
    }
    
    .dropdown-item:active {
        background: #EFF5FA;
    }
</style>
@endpush

@push('scripts')
<script>
    // Per page selector
    document.getElementById('perPageSelect')?.addEventListener('change', function() {
        const url = new URL(window.location.href);
        url.searchParams.set('per_page', this.value);
        window.location.href = url.toString();
    });
</script>
@endpush