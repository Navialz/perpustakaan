{{-- resources/views/user/borrowings/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.borrowings.index') }}">Peminjaman Saya</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm" style="border:none;border-radius:12px;">
            <div class="card-header bg-white py-3 border-bottom">
                <h6 class="fw-bold mb-0"><i class="bi bi-file-text me-2 text-primary"></i>Detail Peminjaman #{{ $borrowing->id }}</h6>
            </div>
            <div class="card-body p-4">
                {{-- Info Buku --}}
                <div class="d-flex gap-4 mb-4 p-3 rounded" style="background:#f8f9fa;">
                    <img src="{{ $borrowing->book->cover_url }}" alt="{{ $borrowing->book->title }}"
                         width="70" height="95" class="rounded shadow-sm object-fit-cover flex-shrink-0">
                    <div>
                        <h5 class="fw-bold mb-1">{{ $borrowing->book->title }}</h5>
                        <p class="text-muted mb-1 small"><i class="bi bi-person me-1"></i>{{ $borrowing->book->author }}</p>
                        <p class="text-muted mb-0 small"><i class="bi bi-building me-1"></i>{{ $borrowing->book->publisher }}, {{ $borrowing->book->year }}</p>
                    </div>
                </div>

                {{-- Detail Peminjaman --}}
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded border">
                            <div class="text-muted small mb-1">Tanggal Pinjam</div>
                            <div class="fw-semibold">{{ $borrowing->borrow_date->format('d M Y') }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded border {{ $borrowing->isOverdue() ? 'border-danger' : '' }}">
                            <div class="text-muted small mb-1">Tenggat Kembali</div>
                            <div class="fw-semibold {{ $borrowing->isOverdue() ? 'text-danger' : '' }}">
                                {{ $borrowing->due_date->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                    @if($borrowing->return_date)
                    <div class="col-6">
                        <div class="p-3 rounded border">
                            <div class="text-muted small mb-1">Tanggal Kembali</div>
                            <div class="fw-semibold text-success">{{ $borrowing->return_date->format('d M Y') }}</div>
                        </div>
                    </div>
                    @endif
                    <div class="col-6">
                        <div class="p-3 rounded border">
                            <div class="text-muted small mb-1">Status</div>
                            <div>
                                @if($borrowing->status === 'dipinjam')
                                    <span class="badge badge-dipinjam fs-6">Dipinjam</span>
                                @else
                                    <span class="badge badge-dikembalikan fs-6">Dikembalikan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Peringatan terlambat --}}
                @if($borrowing->isOverdue())
                <div class="alert alert-danger mt-3 mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian!</strong> Buku sudah melewati tenggat pengembalian.
                    Segera hubungi petugas perpustakaan untuk mengembalikan buku.
                </div>
                @endif

                <div class="mt-4">
                    <a href="{{ route('user.borrowings.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
