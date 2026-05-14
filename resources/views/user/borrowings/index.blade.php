{{-- resources/views/user/borrowings/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Peminjaman Saya</li>
@endsection

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Peminjaman Saya</h4>
    <p class="text-muted mb-0">Riwayat semua buku yang pernah kamu pinjam.</p>
</div>

<div class="card table-card shadow-sm">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-bookmark-check me-2 text-primary"></i>
            Riwayat Peminjaman
            <span class="badge bg-primary ms-2">{{ $borrowings->total() }}</span>
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">#</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tenggat Kembali</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $b)
                    <tr class="{{ $b->isOverdue() ? 'table-warning' : '' }}">
                        <td class="px-4 text-muted small">{{ $loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage() }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $b->book->cover_url }}" alt="{{ $b->book->title }}"
                                     width="38" height="50" class="rounded shadow-sm object-fit-cover">
                                <div>
                                    <div class="fw-semibold small">{{ $b->book->title }}</div>
                                    <div class="text-muted" style="font-size:.75rem;">{{ $b->book->author }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $b->borrow_date->format('d M Y') }}</td>
                        <td class="small {{ $b->isOverdue() ? 'text-danger fw-bold' : 'text-muted' }}">
                            {{ $b->due_date->format('d M Y') }}
                            @if($b->isOverdue())
                                <br><span class="badge bg-danger">Terlambat!</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $b->return_date ? $b->return_date->format('d M Y') : '-' }}
                        </td>
                        <td>
                            @if($b->status === 'dipinjam')
                                <span class="badge badge-dipinjam">Dipinjam</span>
                            @else
                                <span class="badge badge-dikembalikan">Dikembalikan</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('user.borrowings.show', $b) }}" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-bookmark fs-2 d-block mb-2"></i>
                            Kamu belum pernah meminjam buku.
                            <br>
                            <a href="{{ route('user.books.index') }}" class="btn btn-primary btn-sm mt-3">
                                <i class="bi bi-search me-1"></i> Cari Buku
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($borrowings->hasPages())
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">Menampilkan {{ $borrowings->firstItem() }}-{{ $borrowings->lastItem() }} dari {{ $borrowings->total() }}</small>
        {{ $borrowings->links() }}
    </div>
    @endif
</div>
@endsection
