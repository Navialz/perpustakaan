{{-- resources/views/admin/books/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.books.index') }}">Buku</a></li>
    <li class="breadcrumb-item active">Tambah Buku</li>
@endsection

@section('content')
{{-- Header --}}
<div class="position-relative mb-5" style="background: linear-gradient(135deg, #2C4A6E 0%, #1E3A5F 100%); border-radius: 28px; overflow: hidden;">
    <div class="position-absolute top-0 end-0 opacity-10" style="font-size: 200px; transform: rotate(15deg); right: -30px; top: -30px;">
        <i class="bi bi-plus-circle"></i>
    </div>
    <div class="p-4 p-lg-5 position-relative">
        <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="rounded-circle bg-white bg-opacity-20 p-2">
                        <i class="bi bi-plus-lg text-white fs-5"></i>
                    </div>
                    <span class="badge bg-white bg-opacity-20 text-white rounded-pill px-3 py-1">Formulir</span>
                </div>
                <h1 class="text-white fw-bold mb-2" style="font-size: 1.8rem;">Tambah Buku Baru</h1>
                <p class="text-white-50 mb-0">Isi formulir di bawah untuk menambahkan buku ke koleksi perpustakaan</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Form Card --}}
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-body p-4 p-lg-5">
                <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" id="bookForm">
                    @csrf

                    {{-- Progress Step Indicator --}}
                    <div class="d-flex justify-content-between mb-5">
                        <div class="text-center flex-grow-1 position-relative">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px; background: linear-gradient(135deg, #5C9BD5, #7EB3D6) !important;">
                                <i class="bi bi-info-lg fs-6"></i>
                            </div>
                            <span class="small fw-semibold" style="color: #5C9BD5;">Informasi</span>
                            <div class="position-absolute top-50 start-100 translate-middle-y d-none d-md-block" style="width: calc(100% - 40px); height: 2px; background: linear-gradient(90deg, #5C9BD5, #E2EDF2);"></div>
                        </div>
                        <div class="text-center flex-grow-1 position-relative">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-image fs-6 text-muted"></i>
                            </div>
                            <span class="small text-muted">Cover</span>
                            <div class="position-absolute top-50 start-100 translate-middle-y d-none d-md-block" style="width: calc(100% - 40px); height: 2px; background: #E2EDF2;"></div>
                        </div>
                        <div class="text-center flex-grow-1">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 40px; height: 40px;">
                                <i class="bi bi-check-lg fs-6 text-muted"></i>
                            </div>
                            <span class="small text-muted">Selesai</span>
                        </div>
                    </div>

                    <div class="row g-4">
                        {{-- Judul Buku --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Judul Buku <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                                    <i class="bi bi-book text-primary"></i>
                                </span>
                                <input type="text" name="title" 
                                       class="form-control border-0 bg-light rounded-4 @error('title') is-invalid @enderror"
                                       style="padding: 12px 0;"
                                       value="{{ old('title') }}" 
                                       placeholder="Masukkan judul buku"
                                       required>
                            </div>
                            @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Penulis & Penerbit --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Penulis <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                                    <i class="bi bi-person text-primary"></i>
                                </span>
                                <input type="text" name="author" 
                                       class="form-control border-0 bg-light rounded-4 @error('author') is-invalid @enderror"
                                       style="padding: 12px 0;"
                                       value="{{ old('author') }}" 
                                       placeholder="Nama penulis"
                                       required>
                            </div>
                            @error('author') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Penerbit <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                                    <i class="bi bi-building text-primary"></i>
                                </span>
                                <input type="text" name="publisher" 
                                       class="form-control border-0 bg-light rounded-4 @error('publisher') is-invalid @enderror"
                                       style="padding: 12px 0;"
                                       value="{{ old('publisher') }}" 
                                       placeholder="Nama penerbit"
                                       required>
                            </div>
                            @error('publisher') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Tahun & Stok --}}
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Tahun Terbit <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                                    <i class="bi bi-calendar text-primary"></i>
                                </span>
                                <input type="number" name="year" 
                                       class="form-control border-0 bg-light rounded-4 @error('year') is-invalid @enderror"
                                       style="padding: 12px 0;"
                                       value="{{ old('year', date('Y')) }}" 
                                       min="1900" 
                                       max="{{ date('Y') }}"
                                       required>
                            </div>
                            @error('year') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Stok Buku <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0 rounded-4 me-2" style="padding: 0 16px;">
                                    <i class="bi bi-box-seam text-primary"></i>
                                </span>
                                <input type="number" name="stock" 
                                       class="form-control border-0 bg-light rounded-4 @error('stock') is-invalid @enderror"
                                       style="padding: 12px 0;"
                                       value="{{ old('stock', 1) }}" 
                                       min="0"
                                       required>
                            </div>
                            @error('stock') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

 
                        {{-- Deskripsi --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Deskripsi Buku
                            </label>
                            <textarea name="description" rows="4" 
                                      class="form-control border-0 bg-light rounded-4 @error('description') is-invalid @enderror"
                                      style="padding: 16px;"
                                      placeholder="Tulis sinopsis atau deskripsi singkat tentang buku ini...">{{ old('description') }}</textarea>
                            @error('description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            <div class="small text-muted mt-2">
                                <i class="bi bi-info-circle me-1"></i>
                                Deskripsi membantu pengguna memahami isi buku.
                            </div>
                        </div>

                        {{-- Cover Upload --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">
                                Cover Buku
                            </label>
                            <div class="border-2 border-dashed rounded-4 p-4 text-center" style="border: 2px dashed #E2EDF2; background: #F8FBFE; transition: all 0.2s ease;" id="dropzone">
                                <input type="file" name="cover" id="coverInput" class="d-none" accept="image/*">
                                <i class="bi bi-cloud-upload fs-1" style="color: #5C9BD5;"></i>
                                <p class="mt-2 mb-1 fw-semibold" style="color: #2C4A6E;">Klik atau drag & drop untuk upload</p>
                                <small class="text-muted">Format: JPG, PNG, WEBP. Maks. 2MB</small>
                                <div id="coverPreview" class="mt-3 d-none">
                                    <img id="previewImg" src="#" alt="Preview" class="rounded-3 shadow-sm" style="max-height: 180px; max-width: 100%;">
                                    <button type="button" class="btn btn-sm btn-outline-danger mt-2" id="removeCover">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                            @error('cover') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-3 mt-5 pt-3">
                        <button type="submit" class="btn px-5 py-2 fw-semibold" style="background: linear-gradient(135deg, #5C9BD5, #7EB3D6); color: white; border-radius: 40px; box-shadow: 0 4px 12px rgba(92, 155, 213, 0.3); transition: all 0.2s ease;">
                            <i class="bi bi-save me-2"></i> Simpan Buku
                        </button>
                        <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary px-5 py-2 fw-semibold" style="border-radius: 40px;">
                            <i class="bi bi-x-lg me-2"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Sidebar Tips --}}
    <div class="col-lg-4">
        {{-- Tips Card --}}
        <div class="card border-0 mb-4" style="border-radius: 24px; background: linear-gradient(135deg, #EFF5FA, #FFFFFF); box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(92, 155, 213, 0.15);">
                        <i class="bi bi-lightbulb fs-5" style="color: #F59E0B;"></i>
                    </div>
                    <h6 class="fw-bold mb-0" style="color: #2C4A6E;">Tips Pengisian</h6>
                </div>
                <ul class="list-unstyled small" style="color: #5A7A9A;">
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Judul ditulis lengkap sesuai buku aslinya</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Nama penulis sesuai halaman sampul</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Stok diisi sesuai jumlah fisik buku yang tersedia</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Cover berukuran portrait (3:4) untuk tampilan terbaik</span>
                    </li>
                    <li class="mb-3 d-flex gap-2">
                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                        <span>Deskripsi singkat membantu pengguna mencari buku</span>
                    </li>
                   
                </ul>
            </div>
        </div>

        {{-- Info Card --}}
        <div class="card border-0" style="border-radius: 24px; background: white; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(16, 185, 129, 0.15);">
                        <i class="bi bi-info-circle fs-5" style="color: #10B981;"></i>
                    </div>
                    <h6 class="fw-bold mb-0" style="color: #2C4A6E;">Informasi Penting</h6>
                </div>
                <p class="small text-muted mb-3">
                    Buku yang sudah ditambahkan akan langsung muncul di halaman pencarian dan dapat dipinjam oleh anggota.
                </p>
                <div class="alert rounded-4 mb-0" style="background: #EFF5FA; border: none; font-size: 0.75rem;">
                    <i class="bi bi-shield-check me-2 text-primary"></i>
                    Data buku aman dan tersimpan dalam database terenkripsi
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .border-dashed {
        border: 2px dashed #E2EDF2;
        transition: all 0.2s ease;
    }
    .border-dashed:hover {
        border-color: #5C9BD5;
        background: #FFFFFF;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    input:focus, textarea:focus {
        box-shadow: none !important;
    }
    
    /* Drag & drop highlight */
    .drag-over {
        border-color: #5C9BD5 !important;
        background: rgba(92, 155, 213, 0.05) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Preview gambar cover sebelum upload
    const coverInput = document.getElementById('coverInput');
    const previewDiv = document.getElementById('coverPreview');
    const previewImg = document.getElementById('previewImg');
    const dropzone = document.getElementById('dropzone');
    const removeBtn = document.getElementById('removeCover');
    
    // Handle file selection
    coverInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        
        // Validate file type
        if (!file.type.match('image.*')) {
            alert('File harus berupa gambar!');
            coverInput.value = '';
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file maksimal 2MB!');
            coverInput.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(ev) {
            previewImg.src = ev.target.result;
            previewDiv.classList.remove('d-none');
            dropzone.querySelector('i').style.display = 'none';
            dropzone.querySelector('p').style.display = 'none';
            dropzone.querySelector('small').style.display = 'none';
        };
        reader.readAsDataURL(file);
    });
    
    // Remove cover
    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            coverInput.value = '';
            previewDiv.classList.add('d-none');
            previewImg.src = '#';
            dropzone.querySelector('i').style.display = 'block';
            dropzone.querySelector('p').style.display = 'block';
            dropzone.querySelector('small').style.display = 'block';
        });
    }
    
    // Drag & drop functionality
    dropzone.addEventListener('dragover', function(e) {
        e.preventDefault();
        dropzone.classList.add('drag-over');
    });
    
    dropzone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
    });
    
    dropzone.addEventListener('drop', function(e) {
        e.preventDefault();
        dropzone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.match('image.*')) {
            coverInput.files = e.dataTransfer.files;
            // Trigger change event
            const event = new Event('change');
            coverInput.dispatchEvent(event);
        } else {
            alert('Silakan drop file gambar!');
        }
    });
    
    // Click dropzone to trigger file input
    dropzone.addEventListener('click', function() {
        coverInput.click();
    });
</script>
@endpush