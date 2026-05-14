{{-- resources/views/admin/books/show.blade.php --}}
@extends('layouts.app')

@section('title', $book->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
    <li class="breadcrumb-item active">{{ Str::limit($book->title, 30) }}</li>
@endsection

@section('content')
{{-- Header --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-book-half"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-eye text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Detail Buku</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.5rem;">{{ Str::limit($book->title, 60) }}</h1>
                <p class="text-white-50 mb-0">
                    <i class="bi bi-person me-1"></i> {{ $book->author }} 
                    <span class="mx-2">•</span>
                    <i class="bi bi-building me-1"></i> {{ $book->publisher }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold shadow-sm" style="color: #2C4A6E;">
                    <i class="bi bi-pencil me-2"></i> Edit Buku
                </a>
                <button type="button" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <i class="bi bi-trash me-2"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@php
    // Hitung statistik dari data borrowings
    $totalBorrowed = $borrowings->where('status', 'dipinjam')->count();
    $totalReturned = $borrowings->where('status', 'dikembalikan')->count();
@endphp

<div class="row g-4">
    {{-- Left Column - Cover & Info --}}
    <div class="col-lg-4">
        {{-- Cover Card --}}
        <div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <div class="card-body p-4 text-center">
                <div class="position-relative d-inline-block">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
                         class="rounded-4 shadow-lg mb-3" style="max-height: 280px; max-width: 100%; object-fit: cover;">
                    @if($book->stock > 0)
                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #10B981, #34D399); color: white;">
                                <i class="bi bi-check-circle me-1"></i> Tersedia
                            </span>
                        </div>
                    @else
                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                            <span class="badge rounded-pill px-3 py-2" style="background: linear-gradient(135deg, #EF4444, #F87171); color: white;">
                                <i class="bi bi-x-circle me-1"></i> Habis
                            </span>
                        </div>
                    @endif
                </div>
                
                <div class="mt-3">
                    <h4 class="fw-bold mb-1" style="color: #2C4A6E;">{{ $book->title }}</h4>
                    <p class="text-muted mb-2">{{ $book->author }}</p>
                    <p class="small text-muted mb-3">{{ $book->publisher }}, {{ $book->year }}</p>
                    
                    <div class="d-flex justify-content-center gap-3 mb-3">
                        <div class="text-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1" style="width: 45px; height: 45px; background: rgba(92, 155, 213, 0.1);">
                                <i class="bi bi-box-seam fs-5" style="color: #5C9BD5;"></i>
                            </div>
                            <div class="fw-bold" style="color: #2C4A6E;">{{ $book->stock }}</div>
                            <small class="text-muted">Stok</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1" style="width: 45px; height: 45px; background: rgba(245, 158, 11, 0.1);">
                                <i class="bi bi-bookmark-check fs-5" style="color: #F59E0B;"></i>
                            </div>
                            <div class="fw-bold" style="color: #2C4A6E;">{{ $totalBorrowed }}</div>
                            <small class="text-muted">Dipinjam</small>
                        </div>
                        <div class="text-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1" style="width: 45px; height: 45px; background: rgba(16, 185, 129, 0.1);">
                                <i class="bi bi-arrow-return-left fs-5" style="color: #10B981;"></i>
                            </div>
                            <div class="fw-bold" style="color: #2C4A6E;">{{ $totalReturned }}</div>
                            <small class="text-muted">Dikembalikan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi Tambahan --}}
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3" style="color: #2C4A6E;">
                    <i class="bi bi-info-circle me-2" style="color: #5C9BD5;"></i>
                    Informasi Buku
                </h6>
                <div class="small">
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: #E2EDF2 !important;">
                        <span style="color: #5A7A9A;">ID Buku</span>
                        <span class="fw-semibold" style="color: #2C4A6E;">#{{ $book->id }}</span>
                    </div>
                    @if($book->isbn ?? false)
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: #E2EDF2 !important;">
                        <span style="color: #5A7A9A;">ISBN</span>
                        <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->isbn }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: #E2EDF2 !important;">
                        <span style="color: #5A7A9A;">Kategori</span>
                        <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->category ?? 'Belum ditentukan' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom" style="border-color: #E2EDF2 !important;">
                        <span style="color: #5A7A9A;">Ditambahkan</span>
                        <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span style="color: #5A7A9A;">Terakhir update</span>
                        <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->updated_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Column - Deskripsi & Riwayat --}}
    <div class="col-lg-8">
        {{-- Deskripsi Card --}}
        @if($book->description)
        <div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-header bg-transparent border-0 pt-4 px-4">
                <h6 class="fw-bold mb-0" style="color: #2C4A6E;">
                    <i class="bi bi-file-text me-2" style="color: #5C9BD5;"></i>
                    Deskripsi Buku
                </h6>
            </div>
            <div class="card-body p-4 pt-0">
                <p class="mb-0" style="color: #5A7A9A; line-height: 1.7;">{{ $book->description }}</p>
            </div>
        </div>
        @endif

        {{-- Riwayat Peminjaman Card --}}
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #2C4A6E;">
                            <i class="bi bi-clock-history me-2" style="color: #5C9BD5;"></i>
                            Riwayat Peminjaman
                        </h6>
                        <p class="small text-muted mb-0">Riwayat peminjaman buku ini oleh anggota</p>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge rounded-pill px-3 py-2" style="background: #F8FBFE; color: #5C9BD5;">
                            <i class="bi bi-bookmark me-1"></i> {{ $borrowings->total() }} transaksi
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="background: #F8FBFE; border-bottom: 2px solid #E2EDF2;">
                                <th class="px-4 py-3" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">PEMINJAM</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TANGGAL PINJAM</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TENGGAT</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">PENGEMBALIAN</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrowings as $b)
                            <tr style="border-bottom: 1px solid #E2EDF2;">
                                <td class="px-4 py-3">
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
                                    <span style="font-size: 0.8rem; color: #5A7A9A;">
                                        {{ $b->borrow_date->locale('id')->isoFormat('D MMM YYYY') }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge {{ $b->isOverdue() && $b->status == 'dipinjam' ? 'bg-danger' : 'bg-secondary bg-opacity-25 text-dark' }} rounded-pill px-3 py-1" style="font-size: 0.7rem;">
                                        {{ $b->due_date->locale('id')->isoFormat('D MMM YYYY') }}
                                    </span>
                                    @if($b->isOverdue() && $b->status == 'dipinjam')
                                        <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.65rem;">Terlambat</span>
                                    @endif
                                </td>
                                <td class="py-3">
                                    @if($b->return_date)
                                        <span style="font-size: 0.8rem; color: #10B981;">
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
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px; background: rgba(92, 155, 213, 0.1);">
                                            <i class="bi bi-inbox fs-1" style="color: #7EB3D6;"></i>
                                        </div>
                                        <h6 class="fw-semibold" style="color: #2C4A6E;">Belum Ada Riwayat Peminjaman</h6>
                                        <p class="small text-muted mb-0">Buku ini belum pernah dipinjam oleh anggota</p>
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
                <div class="d-flex justify-content-center">
                    {{ $borrowings->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal Hapus --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px; background: rgba(239, 68, 68, 0.1);">
                    <i class="bi bi-trash fs-1" style="color: #EF4444;"></i>
                </div>
                <h5 class="fw-bold mb-2" style="color: #2C4A6E;">Hapus Buku?</h5>
                <p class="text-muted small mb-3">
                    Apakah Anda yakin ingin menghapus buku <strong>"{{ $book->title }}"</strong>?
                    <br>Tindakan ini tidak dapat dibatalkan.
                </p>
                <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                    @csrf @method('DELETE')
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="bi bi-trash me-1"></i> Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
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