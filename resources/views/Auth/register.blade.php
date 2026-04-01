<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountrack - Daftar Akun Ekspedisi</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-dark: #020617;
            --secondary-dark: #112240;
            --accent-emerald: #10b981;
            --accent-cyan: #64ffda;
            --text-light: #e6f1ff;
            --text-muted: #94a3b8;
        }
        
        body {
            background-color: var(--primary-dark);
            color: var(--text-light);
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 2rem 0;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Background Effects */
        .bg-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 10% 10%, rgba(100, 255, 218, 0.03) 0%, transparent 50%),
                        radial-gradient(circle at 90% 90%, rgba(16, 185, 129, 0.03) 0%, transparent 50%);
        }

        /* Particles */
        .stars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-image: 
                radial-gradient(1px 1px at 10% 20%, #fff, transparent),
                radial-gradient(1.2px 1.2px at 80% 40%, #fff, transparent),
                radial-gradient(1px 1px at 50% 80%, #fff, transparent);
            background-size: 300px 300px;
            opacity: 0.15;
            animation: stars-drift 120s linear infinite;
        }

        @keyframes stars-drift {
            from { background-position: 0 0; }
            to { background-position: -500px 1000px; }
        }
        
        /* Premium Register Card */
        .register-card {
            background: rgba(17, 34, 64, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(100, 255, 218, 0.1);
            border-radius: 32px;
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6);
            width: 100%;
            max-width: 500px;
            padding: 3rem;
            animation: card-entry 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
            position: relative;
            z-index: 10;
        }

        @keyframes card-entry {
            from { opacity: 0; transform: scale(0.95) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        
        .header-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .icon-box {
            display: inline-block;
            width: 70px;
            height: 70px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 20px;
            line-height: 70px;
            font-size: 2rem;
            color: var(--accent-emerald);
            margin-bottom: 1.5rem;
            border: 1px solid rgba(100, 255, 218, 0.2);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        .title {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: 1px;
            color: white;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .label-custom {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--accent-cyan);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-emerald);
            font-size: 0.9rem;
            pointer-events: none;
            transition: all 0.3s;
            z-index: 5;
        }

        .form-control-custom {
            background: rgba(2, 6, 23, 0.6) !important;
            border: 1px solid rgba(100, 255, 218, 0.1) !important;
            border-radius: 14px;
            padding: 0.85rem 1rem 0.85rem 3.25rem;
            color: white !important;
            font-size: 0.9rem;
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--accent-cyan) !important;
            background: rgba(2, 6, 23, 0.8) !important;
            box-shadow: 0 0 0 4px rgba(100, 255, 218, 0.05);
            transform: scale(1.01);
        }

        .form-control-custom:focus + .input-icon {
            color: var(--accent-cyan);
            filter: drop-shadow(0 0 5px var(--accent-cyan));
        }

        /* Selection Special */
        select.form-control-custom {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
        }

        .select-arrow {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            font-size: 0.8rem;
        }

        /* Submit Button */
        .btn-register {
            background: linear-gradient(135deg, #10b981 0%, #64ffda 100%);
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-weight: 800;
            color: #020617;
            text-transform: uppercase;
            letter-spacing: 2px;
            width: 100%;
            margin-top: 1.5rem;
            transition: all 0.3s;
            box-shadow: 0 15px 30px -10px rgba(16, 185, 129, 0.4);
        }

        .btn-register:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(16, 185, 129, 0.5);
            filter: brightness(1.1);
        }

        .footer-links {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .link-accent {
            color: var(--accent-cyan);
            text-decoration: none;
            font-weight: 700;
            margin-left: 5px;
            transition: 0.3s;
        }

        .link-accent:hover {
            color: white;
            text-shadow: 0 0 10px var(--accent-cyan);
        }

        /* Form Feedback */
        .error-msg {
            color: #fca5a5;
            font-size: 0.75rem;
            margin-top: 6px;
            display: block;
            padding-left: 4px;
        }

        .info-txt {
            font-size: 0.7rem;
            color: var(--text-muted);
            margin-top: 6px;
            padding-left: 4px;
        }

        /* Scrollbar for long forms */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--primary-dark);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--secondary-dark);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--accent-emerald);
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 2rem 1.5rem;
                margin: 1rem;
                border-radius: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>
    <div class="stars"></div>
    
    <div class="register-card">
        <div class="header-section">
            <div class="icon-box">
                <i class="fas fa-user-plus"></i>
            </div>
            <h1 class="title">PENDAFTARAN AKUN</h1>
            <p class="subtitle">Mulai ekspedisi digital Anda hari ini</p>
        </div>

        @if ($errors->any())
            <div class="alert mb-4 border-0 rounded-4" style="background: rgba(220, 38, 38, 0.1); color: #fca5a5; font-size: 0.8rem;">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf
            
            <div class="form-group">
                <label for="name" class="label-custom"><i class="fas fa-signature"></i> Identitas Lengkap</label>
                <div class="input-group-custom">
                    <input id="name" type="text" class="form-control-custom @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Ahmad Rizki">
                    <i class="fas fa-id-card input-icon"></i>
                </div>
                @error('name') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="email" class="label-custom"><i class="fas fa-envelope"></i> Alamat Email</label>
                <div class="input-group-custom">
                    <input id="email" type="email" class="form-control-custom @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="nama@instansi.com">
                    <i class="fas fa-at input-icon"></i>
                </div>
                @error('email') <span class="error-msg">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label for="username" class="label-custom"><i class="fas fa-user-tag"></i> Username</label>
                <div class="input-group-custom">
                    <input id="username" type="text" class="form-control-custom @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" required placeholder="pendaki_01">
                    <i class="fas fa-user input-icon"></i>
                </div>
                @error('username') <span class="error-msg">{{ $message }}</span> @enderror
            </div>
            {{-- 🛡️ FIX: Role dropdown DIHAPUS — semua user baru otomatis role 'user' --}}
            {{-- Hanya Admin yang bisa assign role elevated via dashboard --}}

            <div class="form-group mt-3">
                <label for="password" class="label-custom"><i class="fas fa-lock"></i> Kata Sandi Baru</label>
                <div class="input-group-custom">
                    <input id="password" type="password" class="form-control-custom @error('password') is-invalid @enderror" name="password" required placeholder="Minimal 6 karakter">
                    <i class="fas fa-unlock-alt input-icon"></i>
                </div>
                @error('password') <span class="error-msg">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password-confirm" class="label-custom"><i class="fas fa-redo-alt"></i> Konfirmasi Sandi</label>
                <div class="input-group-custom">
                    <input id="password-confirm" type="password" class="form-control-custom" name="password_confirmation" required placeholder="Ulangi sandi">
                    <i class="fas fa-history input-icon"></i>
                </div>
            </div>
            
            <div class="form-check mt-2" style="font-size: 0.75rem;">
                <input type="checkbox" class="form-check-input" id="terms" required style="background-color: var(--secondary-dark); border-color: rgba(100, 255, 218, 0.2);">
                <label class="form-check-label text-muted" for="terms">Saya menyetujui Ketentuan Pendakian Nasional</label>
            </div>
            
            <button type="submit" class="btn btn-register">
                Buat Akun Ekspedisi <i class="fas fa-check-circle ms-2"></i>
            </button>
            
            <div class="footer-links">
                Sudah memiliki akses? <a href="{{ route('login') }}" class="link-accent">Masuk Dashboard</a>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Real-time password match validation (optional enhancement)
        document.getElementById('password-confirm').addEventListener('input', function() {
            const pwd = document.getElementById('password').value;
            if (this.value !== pwd) {
                this.style.borderColor = '#ef4444';
            } else {
                this.style.borderColor = 'rgba(100, 255, 218, 0.1)';
            }
        });
    </script>
</body>
</html>