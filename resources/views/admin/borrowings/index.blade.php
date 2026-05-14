{{-- resources/views/admin/borrowings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Manajemen Peminjaman</li>
@endsection

@section('content')
{{-- Header --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-arrow-left-right"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-arrow-left-right text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Transaksi</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.8rem;">Manajemen Peminjaman</h1>
                <p class="text-white-50 mb-0">Kelola semua transaksi peminjaman buku perpustakaan</p>
            </div>
        </div>
    </div>
</div>

{{-- Statistik Ringkas --}}
@php
    $totalBorrowings = $borrowings->total();
    $activeBorrowings = $borrowings->filter(function($b) { return $b->status === 'dipinjam'; })->count();
    $returnedBorrowings = $borrowings->filter(function($b) { return $b->status === 'dikembalikan'; })->count();
    $overdueBorrowings = $borrowings->filter(function($b) { return $b->isOverdue() && $b->status === 'dipinjam'; })->count();
@endphp

<div class="row g-4 mb-5">
    <div class="col-md-3 col-6">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Total Transaksi</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #2C4A6E;">{{ number_format($totalBorrowings) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(92, 155, 213, 0.1);">
                        <i class="bi bi-arrow-left-right fs-3" style="color: #5C9BD5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Sedang Dipinjam</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #F59E0B;">{{ number_format($activeBorrowings) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.1);">
                        <i class="bi bi-bookmark-check fs-3" style="color: #F59E0B;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Dikembalikan</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #10B981;">{{ number_format($returnedBorrowings) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.1);">
                        <i class="bi bi-check-circle fs-3" style="color: #10B981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Terlambat</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #EF4444;">{{ number_format($overdueBorrowings) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(239, 68, 68, 0.1);">
                        <i class="bi bi-clock-history fs-3" style="color: #EF4444;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Section --}}
<div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.borrowings.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-search me-1"></i> Cari Transaksi
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 bg-light rounded-4 ps-0" 
                               style="padding: 12px 0;"
                               placeholder="Cari nama anggota atau judul buku..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-funnel me-1"></i> Filter Status
                    </label>
                    <select name="status" class="form-select bg-light border-0 rounded-4" style="padding: 12px 16px;">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-sort-up me-1"></i> Urutkan
                    </label>
                    <select name="sort" class="form-select bg-light border-0 rounded-4" style="padding: 12px 16px;">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="due_date" {{ request('sort') == 'due_date' ? 'selected' : '' }}>Tenggat Terdekat</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="d-flex gap-2">
                        @if(request('search') || request('status') || request('sort'))
                            <a href="{{ route('admin.borrowings.index') }}" class="btn btn-outline-secondary rounded-4 w-100" style="padding: 12px;">
                                <i class="bi bi-x-circle me-1"></i> Reset
                            </a>
                        @endif
                        <button type="submit" class="btn rounded-4 w-100" style="background: linear-gradient(135deg, #5C9BD5, #7EB3D6); color: white; padding: 12px;">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Peminjaman --}}
<div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: #2C4A6E;">
                    <i class="bi bi-grid-3x3-gap-fill me-2" style="color: #5C9BD5;"></i>
                    Data Peminjaman
                </h5>
                <p class="small text-muted mb-0">Menampilkan {{ $borrowings->firstItem() ?? 0 }} - {{ $borrowings->lastItem() ?? 0 }} dari {{ $borrowings->total() }} transaksi</p>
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
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">ANGGOTA</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">BUKU</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TANGGAL PINJAM</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TENGGAT</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">PENGEMBALIAN</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                        <th class="text-center" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr style="border-bottom: 1px solid #E2EDF2; {{ $b->isOverdue() && $b->status === 'dipinjam' ? 'background: rgba(239, 68, 68, 0.02);' : '' }}">
                        <td class="px-4 py-3">
                            <span class="text-muted" style="font-size: 0.85rem;">
                                {{ $loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage() }}
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex align-items-center gap-2">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($b->user->name) }}&background=5C9BD5&color=fff&size=32&rounded=true"
                                     class="rounded-circle" width="32" height="32">
                                <div>
                                    <div class="fw-semibold" style="color: #2C4A6E; font-size: 0.85rem;">{{ $b->user->name }}</div>
                                    <div style="font-size: 0.7rem; color: #5A7A9A;">{{ $b->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3">
                            <div class="fw-semibold" style="color: #2C4A6E; font-size: 0.85rem;">{{ Str::limit($b->book->title, 30) }}</div>
                            <div style="font-size: 0.7rem; color: #5A7A9A;">{{ $b->book->author }}</div>
                        </td>
                        <td class="py-3">
                            <span style="font-size: 0.8rem; color: #5A7A9A;">
                                {{ $b->borrow_date->locale('id')->isoFormat('D MMM YYYY') }}
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="d-flex flex-column">
                                <span class="badge {{ $b->isOverdue() && $b->status === 'dipinjam' ? 'bg-danger' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill px-3 py-1" style="font-size: 0.7rem; width: fit-content;">
                                    {{ $b->due_date->locale('id')->isoFormat('D MMM YYYY') }}
                                </span>
                                @if($b->isOverdue() && $b->status === 'dipinjam')
                                    <span class="badge bg-danger rounded-pill mt-1" style="font-size: 0.65rem; width: fit-content;">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Terlambat
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3">
                            @if($b->return_date)
                                <span style="font-size: 0.8rem; color: #10B981;">
                                    <i class="bi bi-check-circle me-1"></i>
                                    {{ $b->return_date->locale('id')->isoFormat('D MMM YYYY') }}
                                </span>
                            @else
                                <span class="text-muted" style="font-size: 0.7rem;">-</span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($b->status === 'dipinjam')
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #F59E0B, #F97316); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-bookmark-check me-1"></i> Dipinjam
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #10B981, #34D399); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-check-circle me-1"></i> Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            @if($b->status === 'dipinjam')
                                <button type="button" class="btn btn-sm rounded-3" 
                                        style="background: linear-gradient(135deg, #10B981, #34D399); color: white; padding: 6px 16px;"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#returnModal{{ $b->id }}">
                                    <i class="bi bi-check-lg me-1"></i> Konfirmasi
                                </button>
                                
                                {{-- Modal Konfirmasi Pengembalian --}}
                                <div class="modal fade" id="returnModal{{ $b->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 rounded-4 shadow-lg">
                                            <div class="modal-body p-4 text-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: rgba(16, 185, 129, 0.1);">
                                                    <i class="bi bi-check-circle fs-1" style="color: #10B981;"></i>
                                                </div>
                                                <h5 class="fw-bold mb-2" style="color: #2C4A6E;">Konfirmasi Pengembalian</h5>
                                                <p class="text-muted small mb-3">
                                                    Apakah Anda yakin buku <strong>"{{ $b->book->title }}"</strong>
                                                    <br>telah dikembalikan oleh <strong>{{ $b->user->name }}</strong>?
                                                </p>
                                                <form method="POST" action="{{ route('admin.borrowings.return', $b) }}">
                                                    @csrf @method('PATCH')
                                                    <div class="d-flex gap-2 justify-content-center">
                                                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                                                            <i class="bi bi-x-lg me-1"></i> Batal
                                                        </button>
                                                        <button type="submit" class="btn btn-success rounded-pill px-4">
                                                            <i class="bi bi-check-lg me-1"></i> Ya, Kembalikan
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: #E8F5E9; color: #2E7D32; font-size: 0.7rem;">
                                    <i class="bi bi-check-circle me-1"></i> Selesai
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: rgba(92, 155, 213, 0.1);">
                                    <i class="bi bi-inbox fs-1" style="color: #7EB3D6;"></i>
                                </div>
                                <h6 class="fw-semibold" style="color: #2C4A6E;">Tidak Ada Data Peminjaman</h6>
                                <p class="small text-muted mb-0">
                                    @if(request('search') || request('status'))
                                        Tidak ada hasil untuk filter yang dipilih
                                    @else
                                        Belum ada transaksi peminjaman
                                    @endif
                                </p>
                                @if(request('search') || request('status'))
                                    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-sm rounded-pill mt-3" style="background: #5C9BD5; color: white;">
                                        <i class="bi bi-arrow-left me-1"></i> Hapus Filter
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($borrowings->hasPages())
    <div class="card-footer bg-transparent border-0 pt-3 pb-4 px-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="d-flex gap-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $borrowings->firstItem() }} - {{ $borrowings->lastItem() }} dari {{ $borrowings->total() }} transaksi
                </small>
            </div>
            <div>
                {{ $borrowings->appends(request()->query())->onEachSide(1)->links() }}
            </div>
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
    
    .card {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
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