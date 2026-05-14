{{-- resources/views/user/books/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Katalog Buku</li>
@endsection

@section('content')
{{-- Header --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-book"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-book text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Katalog</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.8rem;">Katalog Buku</h1>
                <p class="text-white-50 mb-0">Temukan dan pinjam buku favoritmu dari koleksi perpustakaan</p>
            </div>
            <div class="d-flex gap-2">
                <span class="badge rounded-pill px-3 py-2" style="background: rgba(255,255,255,0.2); color: white;">
                    <i class="bi bi-collection me-1"></i> {{ number_format($books->total()) }} Buku
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Search & Filter Premium --}}
<div class="card border-0 mb-4" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('user.books.index') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-search me-1"></i> Cari Buku
                    </label>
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
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-calendar me-1"></i> Tahun
                    </label>
                    <select name="year" class="form-select bg-light border-0 rounded-4" style="padding: 12px 16px;">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-sort-up me-1"></i> Urutkan
                    </label>
                    <select name="sort" class="form-select bg-light border-0 rounded-4" style="padding: 12px 16px;">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Judul A-Z</option>
                        <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Judul Z-A</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-2">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="available" id="availableCheck"
                               value="1" {{ request('available') ? 'checked' : '' }} style="cursor: pointer;">
                        <label class="form-check-label" for="availableCheck" style="cursor: pointer;">
                            Tersedia saja
                        </label>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex gap-2 justify-content-end">
                        @if(request()->hasAny(['search','year','available','sort']))
                            <a href="{{ route('user.books.index') }}" class="btn btn-outline-secondary rounded-4 px-4" style="padding: 10px;">
                                <i class="bi bi-x-circle me-1"></i> Reset Filter
                            </a>
                        @endif
                        <button type="submit" class="btn rounded-4 px-4" style="background: linear-gradient(135deg, #5C9BD5, #7EB3D6); color: white; padding: 10px;">
                            <i class="bi bi-search me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Result Info & View Toggle --}}
<div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle" style="color: #5C9BD5;"></i>
            <small class="text-muted">
                Menampilkan <strong>{{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }}</strong> dari <strong>{{ $books->total() }}</strong> buku
                @if(request('search')) untuk "<strong>{{ request('search') }}</strong>" @endif
                @if(request('year')) pada tahun <strong>{{ request('year') }}</strong> @endif
            </small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <div class="btn-group rounded-4 overflow-hidden shadow-sm">
            <button type="button" class="btn btn-light active" id="gridViewBtn" style="padding: 6px 16px;">
                <i class="bi bi-grid-3x3-gap-fill me-1"></i> Grid
            </button>
            <button type="button" class="btn btn-light" id="listViewBtn" style="padding: 6px 16px;">
                <i class="bi bi-list-ul me-1"></i> List
            </button>
        </div>
        <select class="form-select form-select-sm rounded-4" style="width: 100px; border-color: #E2EDF2;" id="perPageSelect">
            <option value="12" {{ request('per_page', 12) == 12 ? 'selected' : '' }}>12 per halaman</option>
            <option value="24" {{ request('per_page') == 24 ? 'selected' : '' }}>24 per halaman</option>
            <option value="48" {{ request('per_page') == 48 ? 'selected' : '' }}>48 per halaman</option>
        </select>
    </div>
</div>

@if($books->isEmpty())
<div class="text-center py-5">
    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; background: rgba(92, 155, 213, 0.1);">
        <i class="bi bi-search fs-1" style="color: #7EB3D6;"></i>
    </div>
    <h5 class="fw-semibold" style="color: #2C4A6E;">Tidak ada buku ditemukan</h5>
    <p class="text-muted small">Coba kata kunci atau filter yang berbeda</p>
    <a href="{{ route('user.books.index') }}" class="btn rounded-pill mt-2" style="background: #5C9BD5; color: white;">
        <i class="bi bi-arrow-left me-1"></i> Tampilkan Semua
    </a>
</div>
@else

{{-- Grid View --}}
<div id="gridView">
    <div class="row g-4">
        @foreach($books as $book)
        <div class="col-sm-6 col-md-4 col-xl-3">
            <div class="card border-0 h-100" style="border-radius: 20px; background: white; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); transition: all 0.3s ease; cursor: pointer;" onclick="window.location='{{ route('user.books.show', $book) }}'">
                <div class="position-relative">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" 
                         class="card-img-top" style="height: 220px; object-fit: cover; border-radius: 20px 20px 0 0;">
                    @if($book->stock > 0)
                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                            <span class="badge rounded-pill px-2 py-1" style="background: linear-gradient(135deg, #10B981, #34D399); color: white; font-size: 0.7rem;">
                                <i class="bi bi-check-circle me-1"></i> Tersedia
                            </span>
                        </div>
                    @else
                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                            <span class="badge rounded-pill px-2 py-1" style="background: linear-gradient(135deg, #EF4444, #F87171); color: white; font-size: 0.7rem;">
                                <i class="bi bi-x-circle me-1"></i> Habis
                            </span>
                        </div>
                    @endif
                </div>
                <div class="card-body d-flex flex-column p-3">
                    <h6 class="fw-bold mb-1 lh-sm" style="color: #2C4A6E; font-size: 0.9rem;">{{ Str::limit($book->title, 40) }}</h6>
                    <p class="text-muted small mb-1">
                        <i class="bi bi-person me-1"></i>{{ Str::limit($book->author, 25) }}
                    </p>
                    <p class="text-muted small mb-3">
                        <i class="bi bi-building me-1"></i>{{ $book->publisher }}, {{ $book->year }}
                    </p>
                    <div class="mt-auto d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-box-seam text-muted" style="font-size: 0.8rem;"></i>
                            <span class="fw-semibold" style="color: #2C4A6E; font-size: 0.85rem;">Stok {{ $book->stock }}</span>
                        </div>
                        <a href="{{ route('user.books.show', $book) }}" class="btn btn-sm rounded-pill" style="background: #5C9BD5; color: white; padding: 6px 16px;">
                            Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- List View (Hidden by default) --}}
<div id="listView" style="display: none;">
    <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr style="background: #F8FBFE; border-bottom: 2px solid #E2EDF2;">
                        <th class="px-4 py-3" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">COVER</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">JUDUL & PENULIS</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">PENERBIT</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">TAHUN</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STOK</th>
                        <th style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">STATUS</th>
                        <th class="text-center" style="color: #5A7A9A; font-size: 0.7rem; font-weight: 700;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr style="border-bottom: 1px solid #E2EDF2;">
                        <td class="px-4 py-3">
                            <img src="{{ $book->cover_url }}" alt="{{ $book->title }}"
                                 width="45" height="60" class="rounded-2 shadow-sm" style="object-fit: cover;">
                        </td>
                        <td class="py-3">
                            <div class="fw-semibold" style="color: #2C4A6E; font-size: 0.85rem;">{{ Str::limit($book->title, 45) }}</div>
                            <div class="small text-muted mt-1">
                                <i class="bi bi-person me-1"></i>{{ $book->author }}
                            </div>
                        </td>
                        <td class="py-3">
                            <span style="font-size: 0.8rem; color: #5A7A9A;">{{ $book->publisher }}</span>
                        </td>
                        <td class="py-3">
                            <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-3 py-1">{{ $book->year }}</span>
                        </td>
                        <td class="py-3">
                            <span class="fw-semibold" style="color: #2C4A6E;">{{ $book->stock }}</span>
                        </td>
                        <td class="py-3">
                            @if($book->stock > 0)
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #10B981, #34D399); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-check-circle me-1"></i> Tersedia
                                </span>
                            @else
                                <span class="badge rounded-pill px-3 py-1" style="background: linear-gradient(135deg, #EF4444, #F87171); color: white; font-size: 0.7rem;">
                                    <i class="bi bi-x-circle me-1"></i> Habis
                                </span>
                            @endif
                        </td>
                        <td class="py-3 text-center">
                            <a href="{{ route('user.books.show', $book) }}" class="btn btn-sm rounded-3" style="background: rgba(92, 155, 213, 0.1); color: #5C9BD5; padding: 6px 16px;">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Pagination --}}
@if($books->hasPages())
<div class="d-flex justify-content-center mt-5">
    {{ $books->appends(request()->query())->onEachSide(1)->links() }}
</div>
@endif
@endif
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
    
    .btn-group .btn.active {
        background: #5C9BD5;
        color: white;
        border-color: #5C9BD5;
    }
    
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-6px);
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
    
    // Grid/List view toggle
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listViewBtn = document.getElementById('listViewBtn');
    const gridView = document.getElementById('gridView');
    const listView = document.getElementById('listView');
    
    // Load saved view preference
    const savedView = localStorage.getItem('catalogView');
    if (savedView === 'list') {
        listViewBtn?.click();
    }
    
    gridViewBtn?.addEventListener('click', function() {
        gridView.style.display = 'block';
        listView.style.display = 'none';
        gridViewBtn.classList.add('active');
        listViewBtn.classList.remove('active');
        localStorage.setItem('catalogView', 'grid');
    });
    
    listViewBtn?.addEventListener('click', function() {
        gridView.style.display = 'none';
        listView.style.display = 'block';
        listViewBtn.classList.add('active');
        gridViewBtn.classList.remove('active');
        localStorage.setItem('catalogView', 'list');
    });
</script>
@endpush