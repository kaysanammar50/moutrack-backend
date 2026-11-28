<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mountrack - Login Admin & Ekspedisi</title>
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
            overflow: hidden;
            position: relative;
        }
        
        /* Animated Gradient Background */
        .bg-gradient-mesh {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: radial-gradient(circle at 20% 30%, rgba(16, 185, 129, 0.05) 0%, transparent 40%),
                        radial-gradient(circle at 80% 70%, rgba(100, 255, 218, 0.05) 0%, transparent 40%);
        }

        /* Floating Stars/Particles */
        .particles {
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: 
                radial-gradient(1px 1px at 20px 30px, #fff, transparent),
                radial-gradient(1.5px 1.5px at 150px 100px, #fff, transparent),
                radial-gradient(1px 1px at 300px 250px, #fff, transparent);
            background-size: 400px 400px;
            opacity: 0.2;
            z-index: -1;
            animation: move-bg 100s linear infinite;
        }

        @keyframes move-bg {
            from { background-position: 0 0; }
            to { background-position: 1000px 1000px; }
        }
        
        /* Premium Glass Card */
        .login-card {
            background: rgba(17, 34, 64, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(100, 255, 218, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 420px;
            padding: 3rem 2.5rem;
            animation: card-slide-up 0.8s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            z-index: 10;
        }

        @keyframes card-slide-up {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo-icon {
            font-size: 3.5rem;
            color: var(--accent-emerald);
            filter: drop-shadow(0 0 15px rgba(16, 185, 129, 0.4));
            margin-bottom: 1rem;
        }

        .brand-name {
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 4px;
            margin-bottom: 0.5rem;
            background: linear-gradient(to right, #64ffda, #10b981);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .brand-tagline {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--accent-cyan);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
            display: block;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-emerald);
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control {
            background: rgba(2, 6, 23, 0.5) !important;
            border: 1px solid rgba(100, 255, 218, 0.1) !important;
            border-radius: 12px;
            padding: 0.75rem 1rem 0.75rem 3rem;
            color: white !important;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control:focus {
            background: rgba(2, 6, 23, 0.8) !important;
            border-color: var(--accent-cyan) !important;
            box-shadow: 0 0 0 4px rgba(100, 255, 218, 0.1) !important;
            transform: translateY(-2px);
        }

        .form-control:focus + .input-icon {
            color: var(--accent-cyan);
            filter: drop-shadow(0 0 5px var(--accent-cyan));
        }

        /* Button Styling */
        .btn-login {
            background: linear-gradient(135deg, #10b981 0%, #64ffda 100%);
            border: none;
            border-radius: 12px;
            padding: 0.85rem;
            font-weight: 800;
            color: #020617;
            text-transform: uppercase;
            letter-spacing: 2px;
            width: 100%;
            margin-top: 1rem;
            transition: all 0.3s;
            box-shadow: 0 10px 20px -10px rgba(16, 185, 129, 0.5);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px -10px rgba(16, 185, 129, 0.6);
            filter: brightness(1.1);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .register-footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        .btn-link {
            color: var(--accent-cyan) !important;
            text-decoration: none !important;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-link:hover {
            color: white !important;
            text-shadow: 0 0 10px var(--accent-cyan);
        }

        /* Float Animation for Logo */
        .floating-logo {
            animation: floating 4s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 2.5rem 1.5rem;
                margin: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-gradient-mesh"></div>
    <div class="particles"></div>
    
    <div class="login-card">
        <div class="logo-container floating-logo">
            <i class="fas fa-mountain logo-icon"></i>
            <h1 class="brand-name">MOUNTRACK</h1>
            <p class="brand-tagline">Admin & Command Center</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-4 mb-4" style="background: rgba(220, 38, 38, 0.1); color: #fca5a5; font-size: 0.85rem;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="username" class="form-label">Identitas Admin</label>
                <div class="input-wrapper">
                    <input id="username" type="text" class="form-control" name="username" value="{{ old('username') }}" required autofocus placeholder="Username">
                    <i class="fas fa-id-badge input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Sandi Akses</label>
                <div class="input-wrapper">
                    <input id="password" type="password" class="form-control" name="password" required placeholder="********">
                    <i class="fas fa-key input-icon"></i>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4" style="font-size: 0.8rem;">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember" style="background-color: var(--secondary-dark); border-color: rgba(100, 255, 218, 0.2);">
                    <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                </div>
                <a href="#" class="btn-link">Lupa akses?</a>
            </div>
            
            <button type="submit" class="btn btn-login">
                Autentikasi Sekarang <i class="fas fa-arrow-right ms-2" style="font-size: 0.8rem;"></i>
            </button>
            
            <div class="register-footer">
                Akun pendaki? <a href="{{ route('user-portal.download') }}" class="btn-link">Unduh Aplikasi Mountrack</a>
            </div>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>