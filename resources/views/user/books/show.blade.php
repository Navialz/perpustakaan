{{-- resources/views/user/books/show.blade.php --}}
@extends('layouts.app')

@section('title', $book->title)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('user.books.index') }}">Katalog</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row g-4 justify-content-center">
    {{-- Cover --}}
    <div class="col-lg-3 text-center">
        <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
             class="rounded shadow img-fluid" style="max-height:320px;">
    </div>

    {{-- Info Buku --}}
    <div class="col-lg-6">
        <div class="mb-3">
            <h3 class="fw-bold mb-1">{{ $book->title }}</h3>
            <p class="text-muted mb-1 fs-6">oleh <strong>{{ $book->author }}</strong></p>
            <p class="text-muted small">{{ $book->publisher }} &bull; {{ $book->year }}</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="p-3 rounded" style="background:#f8f9fa;">
                    <div class="text-muted small mb-1">Penerbit</div>
                    <div class="fw-semibold small">{{ $book->publisher }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="p-3 rounded" style="background:#f8f9fa;">
                    <div class="text-muted small mb-1">Tahun</div>
                    <div class="fw-semibold small">{{ $book->year }}</div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="p-3 rounded" style="background:#f8f9fa;">
                    <div class="text-muted small mb-1">Stok</div>
                    <div class="fw-semibold small {{ $book->stock > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $book->stock > 0 ? $book->stock . ' tersedia' : 'Habis' }}
                    </div>
                </div>
            </div>
        </div>

        @if($book->description)
        <div class="mb-4">
            <h6 class="fw-bold mb-2">Deskripsi</h6>
            <p class="text-muted lh-lg">{{ $book->description }}</p>
        </div>
        @endif

        {{-- Tombol Pinjam --}}
        <div class="d-flex gap-3 flex-wrap">
            @if($alreadyBorrowed)
                <div class="alert alert-warning mb-0 py-2 px-3 rounded-pill small">
                    <i class="bi bi-info-circle me-1"></i>
                    Anda sudah meminjam buku ini. Silakan kembalikan terlebih dahulu.
                </div>
            @elseif($book->stock <= 0)
                <button class="btn btn-secondary px-4" disabled>
                    <i class="bi bi-x-circle me-1"></i> Stok Habis
                </button>
            @else
                <form method="POST" action="{{ route('user.borrowings.store', $book) }}"
                      onsubmit="return confirm('Yakin ingin meminjam buku ini? Tenggat pengembalian 7 hari dari sekarang.')">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-book me-2"></i> Pinjam Sekarang
                    </button>
                </form>
            @endif

            <a href="{{ route('user.books.index') }}" class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        @if(!$alreadyBorrowed && $book->stock > 0)
        <p class="text-muted small mt-3">
            <i class="bi bi-info-circle me-1"></i>
            Buku akan dipinjam selama <strong>7 hari</strong>. Harap kembalikan tepat waktu.
        </p>
        @endif
    </div>
</div>
@endsection
