{{-- resources/views/admin/users/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Anggota</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm text-center" style="border:none;border-radius:12px;">
            <div class="card-body p-4">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3498db&color=fff&size=100"
                     class="rounded-circle shadow mb-3" width="100" height="100">
                <h5 class="fw-bold">{{ $user->name }}</h5>
                <p class="text-muted small mb-3">{{ $user->email }}</p>
                <span class="badge bg-primary px-3 py-2">Anggota</span>
                <div class="row text-center mt-4 g-2">
                    <div class="col-6">
                        <div class="p-3 rounded" style="background:#f0f9ff;">
                            <div class="fw-bold fs-4 text-primary">{{ $user->borrowings()->count() }}</div>
                            <small class="text-muted">Total</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded" style="background:#f0fdf4;">
                            <div class="fw-bold fs-4 text-success">{{ $user->borrowings()->where('status','dipinjam')->count() }}</div>
                            <small class="text-muted">Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card table-card shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Peminjaman</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tenggat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($borrowings as $b)
                            <tr>
                                <td class="px-4">
                                    <div class="fw-semibold small">{{ $b->book->title }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $b->book->author }}</div>
                                </td>
                                <td class="small text-muted">{{ $b->borrow_date->format('d M Y') }}</td>
                                <td class="small {{ $b->isOverdue() ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ $b->due_date->format('d M Y') }}
                                </td>
                                <td>
                                    @if($b->status === 'dipinjam')
                                        <span class="badge badge-dipinjam">Dipinjam</span>
                                    @else
                                        <span class="badge badge-dikembalikan">Dikembalikan</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat peminjaman</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($borrowings->hasPages())
            <div class="card-footer bg-white">{{ $borrowings->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
