{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Admin</li>
@endsection

@section('content')
{{-- Welcome Section --}}
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: #2C4A6E;">
                Selamat datang, {{ auth()->user()->name }}! 👋
            </h4>
            <p class="mb-0" style="color: #5A7A9A;">
                <i class="bi bi-calendar3 me-1"></i> 
                {{ now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
            </p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge px-3 py-2 rounded-pill" style="background: rgba(92, 155, 213, 0.1); color: #5C9BD5;">
                <i class="bi bi-shield-check me-1"></i> Administrator
            </span>
            <span class="badge px-3 py-2 rounded-pill" style="background: rgba(16, 185, 129, 0.1); color: #10B981;">
                <i class="bi bi-building me-1"></i> Perpustakaan Digital
            </span>
        </div>
    </div>
</div>

{{-- Statistik Modern --}}
<div class="row g-4 mb-5">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04); transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #EFF5FA 0%, #E2EDF2 100%);">
                        <i class="bi bi-book-fill fs-3" style="color: #5C9BD5;"></i>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold mb-0" style="font-size: 2rem; color: #2C4A6E;">
                            {{ number_format($stats['total_books'] ?? 0) }}
                        </div>
                        <div class="text-uppercase small fw-semibold" style="color: #5A7A9A; letter-spacing: 0.5px;">
                            Total Buku
                        </div>
                    </div>
                </div>
                <div class="border-top pt-3 mt-2" style="border-color: #E2EDF2 !important;">
                    <small class="text-success">
                        <i class="bi bi-arrow-up-short"></i> +12% dari bulan lalu
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04); transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);">
                        <i class="bi bi-people-fill fs-3" style="color: #2E7D32;"></i>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold mb-0" style="font-size: 2rem; color: #2C4A6E;">
                            {{ number_format($stats['total_users'] ?? 0) }}
                        </div>
                        <div class="text-uppercase small fw-semibold" style="color: #5A7A9A; letter-spacing: 0.5px;">
                            Total Anggota
                        </div>
                    </div>
                </div>
                <div class="border-top pt-3 mt-2" style="border-color: #E2EDF2 !important;">
                    <small class="text-success">
                        <i class="bi bi-arrow-up-short"></i> +8% dari bulan lalu
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04); transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);">
                        <i class="bi bi-arrow-left-right fs-3" style="color: #E65100;"></i>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold mb-0" style="font-size: 2rem; color: #2C4A6E;">
                            {{ number_format($stats['total_borrowings'] ?? 0) }}
                        </div>
                        <div class="text-uppercase small fw-semibold" style="color: #5A7A9A; letter-spacing: 0.5px;">
                            Total Peminjaman
                        </div>
                    </div>
                </div>
                <div class="border-top pt-3 mt-2" style="border-color: #E2EDF2 !important;">
                    <small class="text-info">
                        <i class="bi bi-arrow-right-short"></i> Sepanjang waktu
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 h-100" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04); transition: all 0.3s ease;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 16px; background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD0 100%);">
                        <i class="bi bi-clock-history fs-3" style="color: #C62828;"></i>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold mb-0" style="font-size: 2rem; color: #2C4A6E;">
                            {{ number_format($stats['active_borrowings'] ?? 0) }}
                        </div>
                        <div class="text-uppercase small fw-semibold" style="color: #5A7A9A; letter-spacing: 0.5px;">
                            Sedang Dipinjam
                        </div>
                    </div>
                </div>
                <div class="border-top pt-3 mt-2" style="border-color: #E2EDF2 !important;">
                    <small class="text-warning">
                        <i class="bi bi-exclamation-triangle"></i> Perlu perhatian
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik & Tabel Peminjaman --}}
<div class="row g-4">
    {{-- Tabel Peminjaman Terbaru --}}
    <div class="col-lg-7">
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="fw-bold mb-1" style="color: #2C4A6E;">
                        <i class="bi bi-clock-history me-2" style="color: #5C9BD5;"></i>
                        Peminjaman Terbaru
                    </h6>
                    <small style="color: #5A7A9A;">5 peminjaman terakhir</small>
                </div>
                <a href="{{ route('admin.borrowings.index') }}" class="btn btn-sm rounded-pill px-3 py-1" style="background: #5C9BD5; color: white;">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr style="background: #F8FBFE; border-bottom: 2px solid #E2EDF2;">
                                <th class="px-4 py-3" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">ANGGOTA</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">JUDUL BUKU</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TANGGAL PINJAM</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TENGGAT</th>
                                <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentBorrowings ?? [] as $b)
                            <tr style="border-bottom: 1px solid #E2EDF2;">
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($b->user->name) }}&background=5C9BD5&color=fff&size=32&rounded=true"
                                             class="rounded-circle" width="32" height="32">
                                        <div>
                                            <div class="fw-semibold" style="font-size: 0.85rem; color: #2C4A6E;">
                                                {{ $b->user->name }}
                                            </div>
                                            <div style="font-size: 0.7rem; color: #5A7A9A;">{{ $b->user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span style="font-size: 0.85rem; color: #2C4A6E;">
                                        {{ Str::limit($b->book->title, 35) }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span style="font-size: 0.8rem; color: #5A7A9A;">
                                        {{ \Carbon\Carbon::parse($b->borrow_date)->locale('id')->isoFormat('D MMM YYYY') }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <span class="badge rounded-pill px-3 py-1 {{ $b->isOverdue() && $b->status == 'dipinjam' ? 'bg-danger' : 'bg-secondary bg-opacity-25 text-dark' }}" style="font-size: 0.7rem;">
                                        {{ \Carbon\Carbon::parse($b->due_date)->locale('id')->isoFormat('D MMM YYYY') }}
                                    </span>
                                    @if($b->isOverdue() && $b->status == 'dipinjam') 
                                        <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.65rem;">Terlambat</span>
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
                                        <h6 class="fw-semibold" style="color: #2C4A6E;">Belum Ada Peminjaman</h6>
                                        <p class="small text-muted mb-0">Belum ada aktivitas peminjaman buku</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Aksi Cepat & Statistik Ringkas --}}
    <div class="col-lg-5">
        {{-- Quick Actions --}}
        <div class="card border-0 mb-4" style="border-radius: 24px; background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3 text-white">
                    <i class="bi bi-lightning-charge me-2"></i>
                    Aksi Cepat
                </h6>
                <div class="d-grid gap-3">
                    <a href="{{ route('admin.books.create') }}" class="btn btn-light d-flex align-items-center gap-3 p-3 rounded-4 border-0 text-start" style="transition: all 0.2s ease;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #5C9BD5, #7EB3D6);">
                            <i class="bi bi-plus-circle text-white fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="color: #2C4A6E;">Tambah Buku Baru</div>
                            <small style="color: #5A7A9A;">Tambah koleksi buku ke perpustakaan</small>
                        </div>
                        <i class="bi bi-chevron-right" style="color: #5A7A9A;"></i>
                    </a>
                    
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light d-flex align-items-center gap-3 p-3 rounded-4 border-0 text-start" style="transition: all 0.2s ease;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #2E7D32, #4CAF50);">
                            <i class="bi bi-people text-white fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="color: #2C4A6E;">Lihat Daftar Anggota</div>
                            <small style="color: #5A7A9A;">Kelola akun anggota perpustakaan</small>
                        </div>
                        <i class="bi bi-chevron-right" style="color: #5A7A9A;"></i>
                    </a>
                    
                    <a href="{{ route('admin.borrowings.index') }}?status=dipinjam" class="btn btn-light d-flex align-items-center gap-3 p-3 rounded-4 border-0 text-start" style="transition: all 0.2s ease;">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: linear-gradient(135deg, #E65100, #FF9800);">
                            <i class="bi bi-arrow-repeat text-white fs-5"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="fw-semibold" style="color: #2C4A6E;">Proses Pengembalian</div>
                            <small style="color: #5A7A9A;">Konfirmasi pengembalian buku</small>
                        </div>
                        <i class="bi bi-chevron-right" style="color: #5A7A9A;"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Info Tambahan --}}
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(92, 155, 213, 0.1);">
                        <i class="bi bi-graph-up" style="color: #5C9BD5;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0" style="color: #2C4A6E;">Statistik Singkat</h6>
                        <small style="color: #5A7A9A;">Update terbaru hari ini</small>
                    </div>
                </div>
                <div class="border-top pt-3" style="border-color: #E2EDF2 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span style="color: #5A7A9A; font-size: 0.85rem;">Buku tersedia</span>
                        <span class="fw-bold" style="color: #2C4A6E;">
                            {{ number_format(($stats['total_books'] ?? 0) - ($stats['active_borrowings'] ?? 0)) }}
                        </span>
                    </div>
                    <div class="progress mb-3" style="height: 6px; border-radius: 10px; background: #E2EDF2;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: {{ ($stats['total_books'] ?? 0) > 0 ? (($stats['active_borrowings'] ?? 0) / ($stats['total_books'] ?? 1)) * 100 : 0 }}%; background: linear-gradient(135deg, #5C9BD5, #7EB3D6); border-radius: 10px;">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="color: #5A7A9A; font-size: 0.85rem;">Tingkat peminjaman</span>
                        <span class="fw-bold" style="color: #2C4A6E;">
                            {{ ($stats['total_books'] ?? 0) > 0 ? round((($stats['active_borrowings'] ?? 0) / ($stats['total_books'] ?? 1)) * 100) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .btn-light:hover {
        transform: translateX(5px);
        background: #f8f9fa !important;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-4px);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
</style>
@endpush