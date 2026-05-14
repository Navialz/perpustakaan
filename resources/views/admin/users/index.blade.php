{{-- resources/views/admin/users/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Kelola Anggota')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Kelola Anggota</li>
@endsection

@section('content')
{{-- Header --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-people"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-people text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Manajemen Anggota</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.8rem;">Kelola Anggota</h1>
                <p class="text-white-50 mb-0">Daftar semua anggota perpustakaan digital</p>
            </div>
        </div>
    </div>
</div>

{{-- Statistik Ringkas --}}
@php
    $totalUsers = $users->total();
    $newUsersThisMonth = $users->filter(function($user) {
        return $user->created_at->month == now()->month;
    })->count();
    $activeUsers = $users->filter(function($user) {
        return $user->borrowings_count > 0;
    })->count();
@endphp

<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Total Anggota</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #2C4A6E;">{{ number_format($totalUsers) }}</div>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(92, 155, 213, 0.1);">
                        <i class="bi bi-people fs-3" style="color: #5C9BD5;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Anggota Baru</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #10B981;">{{ number_format($newUsersThisMonth) }}</div>
                        <small class="text-muted">Bulan ini</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(16, 185, 129, 0.1);">
                        <i class="bi bi-person-plus fs-3" style="color: #10B981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0" style="border-radius: 20px; background: white; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small fw-semibold text-uppercase mb-1">Aktif Meminjam</div>
                        <div class="fw-bold" style="font-size: 2rem; color: #F59E0B;">{{ number_format($activeUsers) }}</div>
                        <small class="text-muted">Pernah meminjam</small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: rgba(245, 158, 11, 0.1);">
                        <i class="bi bi-bookmark-check fs-3" style="color: #F59E0B;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-search me-1"></i> Cari Anggota
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0 bg-light rounded-4 ps-0" 
                               style="padding: 12px 0;"
                               placeholder="Cari nama atau email..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-2">
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-4 w-100" style="padding: 12px;">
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

{{-- Tabel Anggota --}}
<div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05); overflow: hidden;">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-1" style="color: #2C4A6E;">
                    <i class="bi bi-grid-3x3-gap-fill me-2" style="color: #5C9BD5;"></i>
                    Daftar Anggota
                </h5>
                <p class="small text-muted mb-0">Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} anggota</p>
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
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">AVATAR</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">INFORMASI ANGGOTA</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TOTAL PINJAMAN</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">BERGABUNG</th>
                        <th class="text-center" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #E2EDF2;">
                        <td class="px-4 py-3">
                            <span class="text-muted" style="font-size: 0.85rem;">
                                {{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}
                            </span>
                        </td>
                        <td class="py-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=5C9BD5&color=fff&size=40&rounded=true&bold=true"
                                 class="rounded-circle shadow-sm" width="40" height="40">
                        </td>
                        <td class="py-3">
                            <div class="fw-semibold" style="color: #2C4A6E; font-size: 0.95rem;">{{ $user->name }}</div>
                            <div class="small mt-1" style="color: #5A7A9A;">
                                <i class="bi bi-envelope me-1" style="font-size: 0.7rem;"></i>
                                {{ $user->email }}
                            </div>
                        </td>
                        <td class="py-3">
                            @if($user->borrowings_count > 0)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #5C9BD5, #7EB3D6); color: white; font-size: 0.75rem;">
                                    <i class="bi bi-bookmark-check me-1"></i> {{ $user->borrowings_count }} kali
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: #F8FBFE; color: #5A7A9A; font-size: 0.75rem;">
                                    <i class="bi bi-bookmark me-1"></i> Belum pernah
                                </span>
                            @endif
                        </td>
                        <td class="py-3">
                            @if($user->borrowings_count > 0 && $user->borrowings->where('status', 'dipinjam')->count() > 0)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #F59E0B, #F97316); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-bookmark-check me-1"></i> Aktif
                                </span>
                            @elseif($user->borrowings_count > 0)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #10B981, #34D399); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-check-circle me-1"></i> Terdaftar
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: #F8FBFE; color: #5A7A9A; font-size: 0.7rem;">
                                    <i class="bi bi-person me-1"></i> Baru
                                </span>
                            @endif
                        </td>
                        <td class="py-3">
                            <div class="d-flex flex-column">
                                <span style="font-size: 0.8rem; color: #2C4A6E;">
                                    {{ $user->created_at->locale('id')->isoFormat('D MMM YYYY') }}
                                </span>
                                <small style="font-size: 0.65rem; color: #5A7A9A;">
                                    {{ $user->created_at->diffForHumans() }}
                                </small>
                            </div>
                        </td>
                        <td class="py-3 text-center">
                            <div class="dropdown">
                                <button class="btn btn-sm rounded-3" style="background: #F8FBFE; width: 32px; height: 32px; padding: 0;" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu border-0 shadow-sm rounded-3 py-2">
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.users.show', $user) }}">
                                            <i class="bi bi-eye me-2 text-primary"></i> Detail
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              onsubmit="return confirm('Yakin hapus anggota \'{{ addslashes($user->name) }}\'? Semua data peminjaman akan ikut terhapus!')">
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
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background: rgba(92, 155, 213, 0.1);">
                                    <i class="bi bi-people fs-1" style="color: #7EB3D6;"></i>
                                </div>
                                <h6 class="fw-semibold" style="color: #2C4A6E;">Tidak Ada Anggota</h6>
                                <p class="small text-muted mb-0">
                                    @if(request('search'))
                                        Tidak ada hasil untuk "{{ request('search') }}"
                                    @else
                                        Belum ada anggota yang terdaftar
                                    @endif
                                </p>
                                @if(request('search'))
                                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm rounded-pill mt-3" style="background: #5C9BD5; color: white;">
                                        <i class="bi bi-arrow-left me-1"></i> Tampilkan semua anggota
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
    
    @if($users->hasPages())
    <div class="card-footer bg-transparent border-0 pt-3 pb-4 px-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div class="d-flex gap-2">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} anggota
                </small>
            </div>
            <div>
                {{ $users->appends(request()->query())->onEachSide(1)->links() }}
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
    
    .dropdown-item:active {
        background: #EFF5FA;
    }
    
    .card {
        transition: all 0.3s ease;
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