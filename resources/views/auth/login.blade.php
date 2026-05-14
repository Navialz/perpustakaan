{{-- resources/views/auth/login.blade.php --}}
{{-- Premium Modern UI dengan Soft Blue Theme - Tanpa Logo --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login – Perpustakaan Digital</title>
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
            background: radial-gradient(circle, rgba(92, 155, 213, 0.15) 0%, rgba(92, 155, 213, 0) 70%);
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
            opacity: 0.5;
        }
        
        .auth-card {
            border: none;
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(0px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.4s ease;
            position: relative;
            z-index: 1;
        }
        
        .auth-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
        }
        
        .auth-header {
            background: linear-gradient(135deg, #5C9BD5 0%, #7EB3D6 50%, #6AA3CE 100%);
            padding: 2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }
        
        .auth-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .auth-header::after {
            content: '';
            position: absolute;
            bottom: -40%;
            left: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }
        
        .auth-header h4, .auth-header p {
            position: relative;
            z-index: 1;
        }
        
        .auth-header h4 {
            letter-spacing: -0.5px;
            font-weight: 800;
        }
        
        .form-control, .input-group-text {
            border-radius: 14px;
            border: 1.5px solid #E2EDF2;
            transition: all 0.25s ease;
            background-color: #F9FBFD;
        }
        
        .input-group-text {
            background-color: #F9FBFD;
            border-right: none;
            border-radius: 14px 0 0 14px;
        }
        
        .form-control {
            border-left: none;
            padding: 12px 0 12px 0;
            border-radius: 0 14px 14px 0;
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            border-color: #7EB3D6;
            box-shadow: 0 0 0 4px rgba(126, 179, 214, 0.15);
            background-color: #FFFFFF;
        }
        
        .form-control:focus + .input-group-text {
            border-color: #7EB3D6;
            background-color: #FFFFFF;
        }
        
        .input-group:focus-within .input-group-text {
            border-color: #7EB3D6;
            background-color: #FFFFFF;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #5C9BD5 0%, #7EB3D6 100%);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(92, 155, 213, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(92, 155, 213, 0.4);
            background: linear-gradient(135deg, #6AA3CE 0%, #8DC0E0 100%);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .form-check-input:checked {
            background-color: #7EB3D6;
            border-color: #7EB3D6;
        }
        
        .form-check-input:focus {
            border-color: #7EB3D6;
            box-shadow: 0 0 0 0.2rem rgba(126, 179, 214, 0.25);
        }
        
        a {
            color: #5C9BD5;
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        a:hover {
            color: #7EB3D6;
            text-decoration: underline;
        }
        
        .alert {
            border-radius: 16px;
            border: none;
            background: linear-gradient(135deg, #FEF3E8, #FFF7ED);
            color: #D97706;
            border-left: 4px solid #F59E0B;
        }
        
        hr {
            opacity: 0.5;
            margin: 1.5rem 0;
            background: linear-gradient(90deg, transparent, #E2EDF2, transparent);
            height: 1px;
            border: none;
        }
        
        #togglePwd {
            border-top-right-radius: 14px;
            border-bottom-right-radius: 14px;
            border-left: none;
            background-color: #F9FBFD;
            border-color: #E2EDF2;
            transition: all 0.2s ease;
        }
        
        #togglePwd:hover {
            background-color: #E8F0F8;
            border-color: #7EB3D6;
        }
        
        /* Label styling */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }
        
        /* Input placeholder */
        .form-control::placeholder {
            color: #A0C4E2;
            font-size: 0.85rem;
        }
        
        /* Animasi fade in */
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
        
        .auth-card {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .bg-circle {
            animation: fadeIn 1s ease-out;
        }
        
        /* Loading state */
        .btn-login.loading {
            pointer-events: none;
            opacity: 0.7;
        }
        
        .btn-login.loading i {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .auth-card {
                border-radius: 24px;
            }
            .auth-header {
                padding: 1.5rem 1rem;
            }
            .card-body {
                padding: 1.5rem !important;
            }
            .btn-login {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    {{-- Dekorasi lingkaran background --}}
    <div class="bg-circle circle-1"></div>
    <div class="bg-circle circle-2"></div>
    <div class="bg-circle circle-3"></div>
    
    <div class="d-flex align-items-center justify-content-center py-5" style="min-height: 100vh;">
        <div style="width:100%;max-width:440px;" class="px-3">
            <div class="card auth-card">
                {{-- Header tanpa logo --}}
                <div class="auth-header text-white text-center py-4 px-4">
                    <h4 class="fw-bold mb-2" style="font-size: 1.6rem;">Perpustakaan Digital</h4>
                    <p class="small opacity-75 mb-0">Sistem Manajemen Perpustakaan Modern</p>
                </div>

                {{-- Form --}}
                <div class="card-body p-4 p-lg-5">
                    <h5 class="fw-bold mb-4 text-center" style="color: #2C4A6E; font-size: 1.25rem;">Selamat Datang Kembali</h5>

                    {{-- Session Error --}}
                    @if($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill mt-1"></i>
                            <div class="flex-grow-1">
                                <strong class="d-block mb-1">Perhatian!</strong>
                                @foreach($errors->all() as $error)
                                    <small class="d-block">{{ $error }}</small>
                                @endforeach
                            </div>
                            <button type="button" class="btn-close btn-close-sm" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        {{-- Email --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: #2C4A6E;">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope" style="color: #7EB3D6;"></i></span>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}"
                                       placeholder="contoh@gmail.com" 
                                       required autofocus>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label fw-semibold mb-0" style="color: #2C4A6E;">Kata Sandi</label>
                                
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock" style="color: #7EB3D6;"></i></span>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan kata sandi" required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePwd">
                                    <i class="bi bi-eye" id="eyeIcon"></i>
                                </button>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Remember --}}
                        <div class="mb-4 d-flex align-items-center justify-content-between">
                            <div class="form-check">
                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                <label for="remember" class="form-check-label small" style="color: #4A6F8F;">Ingat Saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login text-white w-100 py-2 fw-semibold" id="submitBtn">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                        </button>
                    </form>

                    <hr>
                    <p class="text-center small mb-0" style="color: #5A7A9A;">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="fw-semibold" style="color: #5C9BD5;">Daftar Sekarang</a>
                    </p>
                </div>
            </div>
            
            {{-- Footer info --}}
            <div class="text-center mt-4">
                <small class="text-muted opacity-75">
                    <i class="bi bi-shield-check me-1"></i> Sistem Perpustakaan Digital v1.0
                </small>
                <br>
                <small class="text-muted opacity-50" style="font-size: 0.65rem;">
                    &copy; {{ date('Y') }} Perpustakaan Digital. All rights reserved.
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        const toggleBtn = document.getElementById('togglePwd');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        toggleBtn.addEventListener('click', function() {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.className = 'bi bi-eye-slash';
            } else {
                passwordInput.type = 'password';
                eyeIcon.className = 'bi bi-eye';
            }
        });
        
        // Loading state on submit
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        
        loginForm.addEventListener('submit', function(e) {
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
            
            // Re-enable if there's an error after 3 seconds (fallback)
            setTimeout(() => {
                if (submitBtn.classList.contains('loading')) {
                    submitBtn.classList.remove('loading');
                    submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang';
                }
            }, 5000);
        });
        
        // Enter key submit
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                if (activeElement && (activeElement.id === 'email' || activeElement.id === 'password')) {
                    loginForm.dispatchEvent(new Event('submit'));
                }
            }
        });
        
        // Email validation feedback real-time
        const emailInput = document.getElementById('email');
        emailInput.addEventListener('input', function() {
            if (this.value.includes('@') && this.value.includes('.')) {
                this.style.borderColor = '#10B981';
            } else if (this.value.length > 0) {
                this.style.borderColor = '#F59E0B';
            } else {
                this.style.borderColor = '#E2EDF2';
            }
        });
        
        // Auto-dismiss alert after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
                setTimeout(() => bsAlert.close(), 500);
            });
        }, 5000);
    </script>
</body>
</html>