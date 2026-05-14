{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Halo, {{ auth()->user()->name }}! 👋</h4>
    <p class="text-muted mb-0">Selamat datang di Perpustakaan Digital.</p>
</div>

{{-- Statistik User --}}
<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="stat-icon" style="background:#dbeafe;">
                    <i class="bi bi-book-fill text-primary fs-4"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['total_borrowings'] }}</div>
                    <div class="text-muted small">Total Pinjaman</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="stat-icon" style="background:#fef9c3;">
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['active_borrowings'] }}</div>
                    <div class="text-muted small">Sedang Dipinjam</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card stat-card shadow-sm">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="stat-icon" style="background:#dcfce7;">
                    <i class="bi bi-check-circle-fill text-success fs-4"></i>
                </div>
                <div>
                    <div class="fs-2 fw-bold">{{ $stats['returned'] }}</div>
                    <div class="text-muted small">Dikembalikan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Peminjaman Aktif --}}
    <div class="col-lg-8">
        <div class="card table-card shadow-sm">
            <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                <h6 class="fw-bold mb-0"><i class="bi bi-hourglass-split me-2 text-warning"></i>Buku yang Sedang Dipinjam</h6>
                <a href="{{ route('user.borrowings.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Buku</th>
                                <th>Tenggat Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activeBorrowings as $b)
                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $b->book->cover_url }}" alt="{{ $b->book->title }}"
                                             width="38" height="50" class="rounded shadow-sm object-fit-cover">
                                        <div>
                                            <div class="fw-semibold small">{{ $b->book->title }}</div>
                                            <div class="text-muted" style="font-size:.75rem;">{{ $b->book->author }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small {{ $b->isOverdue() ? 'text-danger fw-bold' : 'text-muted' }}">
                                    {{ $b->due_date->format('d M Y') }}
                                    @if($b->isOverdue())
                                        <br><span class="badge bg-danger">Terlambat!</span>
                                    @elseif($b->due_date->diffInDays(now()) <= 2)
                                        <br><span class="badge bg-warning text-dark">Segera!</span>
                                    @endif
                                </td>
                                <td><span class="badge badge-dipinjam">Dipinjam</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Tidak ada buku yang sedang dipinjam.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat --}}
    <div class="col-lg-4">
        <div class="card shadow-sm" style="border:none;border-radius:12px;">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-lightning-charge me-2 text-warning"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body d-flex flex-column gap-3">
                <a href="{{ route('user.books.index') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <i class="bi bi-search fs-5"></i>
                    <div class="text-start">
                        <div class="fw-semibold">Cari Buku</div>
                        <small class="opacity-75">Jelajahi koleksi buku</small>
                    </div>
                </a>
                <a href="{{ route('user.borrowings.index') }}" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                    <i class="bi bi-bookmark-check fs-5"></i>
                    <div class="text-start">
                        <div class="fw-semibold">Riwayat Peminjaman</div>
                        <small class="opacity-75">Lihat semua transaksi</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
