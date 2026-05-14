{{-- resources/views/errors/403.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>403 – Akses Ditolak | Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(145deg, #E8F0F8 0%, #D4E4F0 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }
        
        /* Background pattern halus */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%2399C1DE' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }
        
        /* Dekorasi lingkaran */
        .bg-circle {
            position: fixed;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(92, 155, 213, 0.12) 0%, rgba(92, 155, 213, 0) 70%);
            pointer-events: none;
            z-index: 0;
        }
        
        .circle-1 {
            width: 400px;
            height: 400px;
            top: -150px;
            right: -150px;
        }
        
        .circle-2 {
            width: 300px;
            height: 300px;
            bottom: -100px;
            left: -100px;
        }
        
        .circle-3 {
            width: 200px;
            height: 200px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.3;
        }
        
        /* Card Error */
        .error-card {
            border: none;
            border-radius: 48px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(0px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
            position: relative;
            z-index: 1;
            max-width: 560px;
            width: 100%;
        }
        
        .error-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
        }
        
        /* Header gradien dengan warna merah/peringatan */
        .error-header {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 50%, #F87171 100%);
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .error-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .error-header::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }
        
        /* Angka 403 */
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            color: white;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            letter-spacing: -0.05em;
            line-height: 1;
            position: relative;
            z-index: 1;
        }
        
        .error-icon {
            font-size: 5rem;
            position: relative;
            z-index: 1;
        }
        
        /* Button styling */
        .btn-back {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
            border: none;
            border-radius: 40px;
            padding: 12px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.3);
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.4);
            background: linear-gradient(135deg, #EF4444 0%, #F87171 100%);
        }
        
        .btn-outline-custom {
            border-radius: 40px;
            padding: 12px 28px;
            font-weight: 600;
            border: 1.5px solid #DC2626;
            color: #DC2626;
            background: transparent;
            transition: all 0.3s ease;
        }
        
        .btn-outline-custom:hover {
            background: #DC2626;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
        }
        
        /* Suggestions list */
        .suggestions {
            background: #FEF2F2;
            border-radius: 20px;
            padding: 1rem 1.5rem;
            border-left: 4px solid #EF4444;
        }
        
        .suggestions li {
            margin-bottom: 0.5rem;
            color: #991B1B;
            font-size: 0.85rem;
        }
        
        .suggestions li:last-child {
            margin-bottom: 0;
        }
        
        .suggestions i {
            color: #EF4444;
            margin-right: 10px;
        }
        
        /* Role badge */
        .role-badge {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 30px;
            padding: 6px 16px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        /* Animasi */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        .error-card {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .bg-circle {
            animation: fadeIn 1s ease-out;
        }
        
        .floating {
            animation: float 3s ease-in-out infinite;
        }
        
        .shake {
            animation: shake 0.5s ease-in-out;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
            .error-card {
                border-radius: 32px;
                margin: 1rem;
            }
            .error-header {
                padding: 1.5rem;
            }
            .error-code {
                font-size: 5rem;
            }
            .error-icon {
                font-size: 3rem;
            }
            .btn-back, .btn-outline-custom {
                padding: 10px 20px;
                font-size: 0.85rem;
            }
            .suggestions {
                padding: 0.75rem 1rem;
            }
        }
    </style>
</head>
<body>
    {{-- Dekorasi lingkaran background --}}
    <div class="bg-circle circle-1"></div>
    <div class="bg-circle circle-2"></div>
    <div class="bg-circle circle-3"></div>
    
    <div class="d-flex align-items-center justify-content-center min-vh-100 p-3">
        <div class="error-card">
            {{-- Header dengan animasi --}}
            <div class="error-header text-white text-center">
                <div class="floating">
                    <div class="error-icon mb-3">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div class="error-code">403</div>
                    <div class="mt-2">
                        <span class="role-badge">
                            <i class="bi bi-exclamation-triangle me-1"></i> Akses Ditolak
                        </span>
                    </div>
                </div>
            </div>
            
            {{-- Content --}}
            <div class="card-body p-4 p-lg-5 text-center">
                <h4 class="fw-bold mb-2" style="color: #991B1B;">Maaf, Anda tidak memiliki akses</h4>
                <p class="text-muted mb-4">
                    Halaman ini memerlukan hak akses khusus yang tidak dimiliki oleh akun Anda saat ini.
                </p>
                
                {{-- Informasi Role --}}
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background: #F8FBFE;">
                        <i class="bi bi-person-circle" style="color: #5C9BD5;"></i>
                        <span class="small text-muted">Role Anda saat ini:</span>
                        @auth
                            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-primary' }} rounded-pill px-3 py-1">
                                {{ auth()->user()->isAdmin() ? 'Administrator' : 'Anggota' }}
                            </span>
                        @else
                            <span class="badge bg-secondary rounded-pill px-3 py-1">Tamu</span>
                        @endauth
                    </div>
                </div>
                
                {{-- Suggestions --}}
                <div class="suggestions text-start mb-4">
                    <small class="fw-semibold d-block mb-2" style="color: #991B1B;">
                        <i class="bi bi-lightbulb me-1"></i> Kemungkinan penyebab:
                    </small>
                    <ul class="list-unstyled mb-0">
                        <li><i class="bi bi-shield-exclamation"></i> Anda mencoba mengakses halaman administrator</li>
                        <li><i class="bi bi-person-x"></i> Akun Anda tidak memiliki izin yang cukup</li>
                        <li><i class="bi bi-box-arrow-right"></i> Sesi login Anda mungkin telah berakhir</li>
                    </ul>
                </div>
                
                {{-- Action buttons --}}
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button onclick="window.history.back()" class="btn btn-outline-custom">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </button>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-back text-white">
                                <i class="bi bi-house me-2"></i> Dashboard Admin
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="btn btn-back text-white">
                                <i class="bi bi-house me-2"></i> Dashboard User
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-back text-white">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Halaman Login
                        </a>
                    @endauth
                </div>
                
                {{-- Bantuan --}}
                <div class="mt-4 pt-2">
                    <small class="text-muted">
                        <i class="bi bi-envelope me-1"></i> 
                        Butuh bantuan? Hubungi <a href="mailto:admin@perpustakaan.com" style="color: #5C9BD5;">admin@perpustakaan.com</a>
                    </small>
                </div>
            </div>
            
            {{-- Footer --}}
            <div class="card-footer bg-transparent border-0 pb-4 text-center">
                <small class="text-muted opacity-50">
                    <i class="bi bi-shield-check me-1"></i> Perpustakaan Digital v2.0
                </small>
                <br>
                <small class="text-muted opacity-50" style="font-size: 0.65rem;">
                    &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
                </small>
            </div>
        </div>
    </div>
    
    <script>
        // Shake animation on load untuk efek peringatan
        setTimeout(() => {
            const icon = document.querySelector('.error-icon');
            if (icon) {
                icon.classList.add('shake');
                setTimeout(() => {
                    icon.classList.remove('shake');
                }, 500);
            }
        }, 100);
        
        // Tombol kembali fallback
        function goBack() {
            if (document.referrer) {
                window.history.back();
            } else {
                @auth
                    @if(auth()->user()->isAdmin())
                        window.location.href = "{{ route('admin.dashboard') }}";
                    @else
                        window.location.href = "{{ route('user.dashboard') }}";
                    @endif
                @else
                    window.location.href = "{{ route('login') }}";
                @endauth
            }
        }
    </script>
</body>
</html>