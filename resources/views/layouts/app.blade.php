{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2C4A6E">
    <title>@yield('title', 'Perpustakaan Digital')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%235C9BD5'><path d='M3.5 2.5a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5V3a.5.5 0 0 0-.5-.5h-9zM4 4h8v7H4V4z'/></svg>">

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    {{-- Font Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    {{-- AOS Animation --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
            --primary: #5C9BD5;
            --primary-dark: #4A8AC4;
            --primary-light: #7EB3D6;
            --primary-soft: #EFF5FA;
            --secondary: #6AA3CE;
            --bg-light: #F0F4F9;
            --bg-white: #FFFFFF;
            --text-dark: #1E293B;
            --text-muted: #64748B;
            --text-light: #94A3B8;
            --border-light: #E2E8F0;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --info: #3B82F6;
            --purple: #8B5CF6;
            --pink: #EC4899;
            --gradient-primary: linear-gradient(135deg, #5C9BD5 0%, #7EB3D6 100%);
            --gradient-dark: linear-gradient(180deg, #1E293B 0%, #0F172A 100%);
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
            --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        /* ---- Custom Scrollbar ---- */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--border-light);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* ---- Sidebar Modern Premium ---- */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #1E293B 0%, #0F172A 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-2xl);
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar .brand {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 16px;
            position: relative;
            overflow: hidden;
        }

        .sidebar .brand::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(92, 155, 213, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .sidebar .brand h5 {
            color: #fff;
            margin: 0;
            font-weight: 800;
            font-size: 1.35rem;
            letter-spacing: -0.5px;
            position: relative;
            z-index: 1;
        }

        .sidebar .brand h5 i {
            color: var(--primary-light);
            font-size: 1.5rem;
        }

        .sidebar .brand small {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.65rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            position: relative;
            z-index: 1;
        }

        .sidebar .section-title {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 24px 24px 10px;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.65);
            padding: 12px 24px;
            border-radius: 0;
            margin: 0;
            transition: all 0.25s ease;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            position: relative;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(92, 155, 213, 0.1);
            border-left-color: var(--primary-light);
        }

        .sidebar .nav-link.active {
            color: #fff;
            background: linear-gradient(90deg, rgba(92, 155, 213, 0.15) 0%, transparent 100%);
            border-left-color: var(--primary);
        }

        .sidebar .nav-link i {
            width: 28px;
            margin-right: 12px;
            font-size: 1.2rem;
        }

        /* Sidebar Footer / Logout */
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(15, 23, 42, 0.95);
        }

        .logout-btn {
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            transform: translateX(4px);
        }

        .logout-btn button {
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            padding: 8px 0;
            transition: color 0.2s ease;
        }

        .logout-btn button:hover {
            color: #FCA5A5;
        }

        .logout-btn button i {
            margin-right: 12px;
            width: 28px;
        }

        /* ---- Main Content ---- */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* ---- Topbar Premium ---- */
        .topbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-light);
            padding: 12px 32px;
            position: sticky;
            top: 0;
            z-index: 99;
            transition: all 0.3s ease;
        }

        .topbar.scrolled {
            box-shadow: var(--shadow-md);
            background: rgba(255, 255, 255, 0.98);
        }

        .breadcrumb {
            margin-bottom: 0;
        }

        .breadcrumb-item {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .breadcrumb-item.active {
            color: var(--primary);
            font-weight: 600;
        }

        .breadcrumb-item a {
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--primary);
        }

        /* User Dropdown Premium */
        .user-dropdown {
            cursor: pointer;
            transition: all 0.2s ease;
            padding: 6px 12px;
            border-radius: 50px;
        }

        .user-dropdown:hover {
            background: var(--bg-light);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            object-fit: cover;
            border: 2px solid var(--primary-light);
            transition: transform 0.2s ease;
        }

        .user-dropdown:hover .user-avatar {
            transform: scale(1.05);
        }

        .dropdown-menu-premium {
            border: none;
            border-radius: 20px;
            box-shadow: var(--shadow-xl);
            padding: 12px;
            min-width: 240px;
            margin-top: 12px;
        }

        .dropdown-menu-premium .dropdown-item {
            border-radius: 12px;
            padding: 10px 16px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .dropdown-menu-premium .dropdown-item:hover {
            background: var(--bg-light);
            transform: translateX(4px);
        }

        .dropdown-menu-premium .dropdown-item i {
            margin-right: 12px;
            width: 20px;
        }

        /* ---- Stat Card Premium ---- */
        .stat-card {
            border: none;
            border-radius: 24px;
            background: var(--bg-white);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            position: relative;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-xl);
        }

        /* ---- Book Card Premium ---- */
        .book-card {
            border: none;
            border-radius: 20px;
            background: var(--bg-white);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
        }

        .book-cover {
            height: 220px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .book-card:hover .book-cover {
            transform: scale(1.05);
        }

        /* ---- Table Premium ---- */
        .table-card {
            border: none;
            border-radius: 24px;
            overflow: hidden;
            background: var(--bg-white);
            box-shadow: var(--shadow-sm);
        }

        .table thead th {
            background: #F8FAFC;
            border-bottom: 2px solid var(--border-light);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .table tbody tr {
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #F8FAFC;
        }

        /* ---- Badges Premium ---- */
        .badge {
            padding: 6px 12px;
            font-weight: 600;
            font-size: 0.7rem;
            border-radius: 30px;
        }

        .badge-dipinjam { 
            background: linear-gradient(135deg, #F59E0B, #F97316);
            color: white;
        }
        .badge-dikembalikan { 
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
        }
        .badge-terlambat { 
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
        }
        .badge-tersedia {
            background: linear-gradient(135deg, #10B981, #34D399);
            color: white;
        }
        .badge-habis {
            background: linear-gradient(135deg, #EF4444, #F87171);
            color: white;
        }

        /* ---- Alert Premium ---- */
        .alert {
            border: none;
            border-radius: 20px;
            padding: 1rem 1.5rem;
        }

        .alert-success {
            background: linear-gradient(135deg, #D1FAE5, #A7F3D0);
            color: #065F46;
        }

        .alert-danger {
            background: linear-gradient(135deg, #FEE2E2, #FECACA);
            color: #991B1B;
        }

        .alert-warning {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            color: #92400E;
        }

        .alert-info {
            background: linear-gradient(135deg, #DBEAFE, #BFDBFE);
            color: #1E40AF;
        }

        /* ---- Content Area ---- */
        .content-area {
            padding: 32px;
        }

        /* ---- Page Title ---- */
        .page-title {
            font-size: 1.875rem;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -0.5px;
            margin-bottom: 1.5rem;
        }

        /* ---- Buttons Premium ---- */
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            border-radius: 14px;
            padding: 10px 24px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(92, 155, 213, 0.35);
        }

        .btn-outline-primary {
            border-radius: 14px;
            border: 1.5px solid var(--primary);
            color: var(--primary);
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        /* ---- Loading Spinner ---- */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--border-light);
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ---- Responsive ---- */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1050;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .content-area {
                padding: 20px;
            }
            .page-title {
                font-size: 1.5rem;
            }
            .topbar {
                padding: 10px 16px;
            }
        }

        /* Sidebar overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1040;
            display: none;
        }

        .sidebar-overlay.show {
            display: block;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .content-area > * {
            animation: fadeInUp 0.4s ease-out;
        }
        
        /* Toast Notification */
        .toast-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1100;
            min-width: 300px;
        }
        
        /* Skeleton Loading */
        .skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: skeleton 1.5s infinite;
            border-radius: 8px;
        }
        
        @keyframes skeleton {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- Loading Overlay --}}
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
</div>

{{-- Sidebar Overlay --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>

{{-- Sidebar Premium --}}
<nav class="sidebar shadow-lg">
    <div class="brand">
        <h5><i class="bi bi-book-half me-2"></i>Pustaka</h5>
        <small>Digital Library System</small>
    </div>

    <div>
        @if(auth()->user()->isAdmin())
            {{-- Navigasi Admin --}}
            <div class="section-title">Navigation</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="section-title">Management</div>
            <a href="{{ route('admin.books.index') }}" class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Kelola Buku
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Kelola Anggota
            </a>
            <a href="{{ route('admin.borrowings.index') }}" class="nav-link {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Peminjaman
            </a>
        @else
            {{-- Navigasi User --}}
            <div class="section-title">Navigation</div>
            <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house"></i> Dashboard
            </a>

            <div class="section-title">Library</div>
            <a href="{{ route('user.books.index') }}" class="nav-link {{ request()->routeIs('user.books.*') ? 'active' : '' }}">
                <i class="bi bi-search"></i> Cari Buku
            </a>
            <a href="{{ route('user.borrowings.index') }}" class="nav-link {{ request()->routeIs('user.borrowings.*') ? 'active' : '' }}">
                <i class="bi bi-bookmark-check"></i> Peminjaman Saya
            </a>
        @endif
    </div>

    {{-- Sidebar Footer --}}
    <div class="sidebar-footer">
        <div class="logout-btn">
            <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                @csrf
                <button type="submit">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
        <div class="mt-3 text-center">
            <small style="color: rgba(255,255,255,0.2); font-size: 0.65rem;">v1.0.0</small>
        </div>
    </div>
</nav>

{{-- Main Content --}}
<div class="main-content">
    {{-- Topbar Premium --}}
    <div class="topbar d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <button class="btn d-md-none border-0 bg-transparent p-2" id="sidebarToggle" style="color: var(--primary);">
                <i class="bi bi-list fs-2"></i>
            </button>
            <nav aria-label="breadcrumb" class="d-none d-md-block">
                <ol class="breadcrumb mb-0">
                    @yield('breadcrumb')
                </ol>
            </nav>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
                <div class="user-dropdown d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="fw-semibold d-none d-sm-block" style="color: var(--text-dark);">{{ auth()->user()->name }}</span>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=5C9BD5&color=fff&size=42&rounded=true&bold=true&length=2"
                         class="user-avatar" alt="Avatar">
                </div>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium">
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person-circle text-primary"></i> My Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-gear text-muted"></i> Settings
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-left"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- Flash Messages Premium --}}
    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                <span>{{ session('error') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning alert-dismissible fade show shadow-sm d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <span>{{ session('warning') }}</span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    {{-- Page Content --}}
    <div class="content-area">
        @yield('content')
    </div>
</div>

{{-- Toast Notification Container --}}
<div class="toast-notification" id="toastContainer"></div>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 600,
        once: true,
        offset: 50
    });
    
    // Toggle sidebar di mobile
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const sidebarToggle = document.getElementById('sidebarToggle');
    
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        });
    }
    
    if (overlay) {
        overlay.addEventListener('click', function () {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        });
    }
    
    // Topbar scroll effect
    window.addEventListener('scroll', function() {
        const topbar = document.querySelector('.topbar');
        if (window.scrollY > 50) {
            topbar.classList.add('scrolled');
        } else {
            topbar.classList.remove('scrolled');
        }
    });
    
    // Auto-hide alert setelah 4 detik
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(el);
            bsAlert.close();
        });
    }, 4000);
    
    // Active link highlight
    document.querySelectorAll('.sidebar .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && window.location.pathname === href) {
            link.classList.add('active');
        } else if (href && window.location.pathname.includes(href) && href !== '/admin/dashboard') {
            link.classList.add('active');
        }
    });
    
    // Show loading overlay on form submit
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function() {
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                loadingOverlay.style.display = 'flex';
            }
        });
    });
    
    // Function to show toast notification
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        const toast = document.createElement('div');
        toast.className = 'toast align-items-center text-white border-0 mb-2';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        const bgColor = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-warning');
        
        toast.innerHTML = `
            <div class="d-flex ${bgColor} rounded-3 shadow-lg">
                <div class="toast-body">
                    <i class="bi ${type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        container.appendChild(toast);
        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', () => toast.remove());
    };
    
    // Prevent accidental logout
    const logoutForm = document.getElementById('logoutForm');
    if (logoutForm) {
        logoutForm.addEventListener('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin keluar?')) {
                e.preventDefault();
            }
        });
    }
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
                menu.classList.remove('show');
            });
        }
    });
</script>

@stack('scripts')
</body>
</html>