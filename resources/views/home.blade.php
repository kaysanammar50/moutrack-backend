<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moutrack - Teman Setia Pendakianmu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap');

        :root {
            /* Midnight Premium Theme Variables */
            --bg-midnight: #0f172a;       /* Slate 900 */
            --bg-midnight-light: #1e293b; /* Slate 800 */
            --bg-midnight-dark: #020617;  /* Slate 950 */
            
            --accent-emerald: #10b981;
            --accent-orange: #f59e0b;
            --accent-cyan: #06b6d4;
            --text-mist: #F4F7F6;
            
            --glass-border: rgba(255, 255, 255, 0.1);
            --glass-bg: rgba(30, 41, 59, 0.7);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-midnight);
            color: var(--text-mist);
            scroll-behavior: smooth;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(16, 185, 129, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(6, 182, 212, 0.1) 0%, transparent 40%);
        }

        /* Glassmorphism Utilities */
        .glass-nav {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
        }
        
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-orange) 0%, #ea580c 100%);
            color: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.3);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(245, 158, 11, 0.5);
            filter: brightness(1.1);
        }

        /* Feature Icons */
        .feature-icon-box {
            background: rgba(255, 255, 255, 0.05);
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border: 1px solid var(--glass-border);
            transition: all 0.3s ease;
        }
        
        .group:hover .feature-icon-box {
            background: rgba(16, 185, 129, 0.1);
            border-color: var(--accent-emerald);
        }

        /* Mountain Cards */
        .mountain-card {
            background: var(--bg-midnight-light);
            border: 1px solid var(--glass-border);
            transition: all 0.4s ease;
        }

        .mountain-card:hover {
            border-color: var(--accent-emerald);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.5);
        }

        .step-number {
            font-size: 4rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.05);
            position: absolute;
            top: -20px;
            left: -10px;
            z-index: 0;
        }

        .gradient-text {
            background: linear-gradient(to right, #fff, var(--accent-orange));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--bg-midnight); }
        ::-webkit-scrollbar-thumb { background: var(--bg-midnight-light); border-radius: 10px; border: 1px solid var(--glass-border); }
        ::-webkit-scrollbar-thumb:hover { background: var(--accent-emerald); }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="glass-nav fixed w-full z-50 py-4 px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2 text-2xl font-extrabold tracking-tighter">
                <i class="fas fa-mountain-sun text-[#FF7A30]"></i>
                <span>MOUTRACK<span class="text-[#FF7A30]">.</span></span>
            </div>
            
            <div class="hidden md:flex gap-8 font-semibold text-sm uppercase tracking-widest">
                <a href="#features" class="hover:text-[#FF7A30] transition">Fitur</a>
                <a href="#explore" class="hover:text-[#FF7A30] transition">Destinasi</a>
                <a href="#how" class="hover:text-[#FF7A30] transition">Cara Kerja</a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    @if(Auth::user()->role === 'admin' || Auth::user()->role === 'officer')
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold hover:text-[#FF7A30] transition tracking-widest uppercase">Dashboard</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-500 border border-red-500/20 px-4 py-2 rounded-xl text-xs font-bold tracking-widest transition">
                            LOGOUT
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold hover:text-[#FF7A30] transition tracking-widest uppercase">Login</a>
                    <a href="#download" class="btn-primary px-6 py-2.5 rounded-full text-sm font-bold">
                        INSTALL SEKARANG
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section px-6 pt-20" style="background: linear-gradient(to bottom, transparent, var(--bg-midnight));">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 text-xs font-bold tracking-widest uppercase text-emerald-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Aplikasi Pendakian #1 di Indonesia
                </div>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-[1.1]">
                    Puncak Impian <br> <span class="gradient-text">Dalam Genggaman.</span>
                </h1>
                <p class="text-lg text-gray-400 leading-relaxed max-w-lg">
                    Jangan biarkan petualanganmu terhambat. Moutrack memberikan navigasi offline, info kuota pendakian real-time, dan komunitas SOS yang siap menjagamu.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://play.google.com/store/apps/details?id=com.mountrack" target="_blank" rel="noopener" class="btn-primary flex items-center gap-3 px-8 py-4 rounded-2xl font-bold">
                        <i class="fab fa-google-play text-2xl"></i>
                        <div class="text-left">
                            <p class="text-[10px] uppercase opacity-80 leading-none">Get it on</p>
                            <p class="text-lg leading-none">Google Play</p>
                        </div>
                    </a>
                    <button class="bg-white/5 hover:bg-white/10 backdrop-blur-md border border-white/10 flex items-center gap-3 px-8 py-4 rounded-2xl font-bold transition">
                        <i class="fab fa-apple text-2xl"></i>
                        <div class="text-left">
                            <p class="text-[10px] uppercase opacity-80 leading-none">Download on the</p>
                            <p class="text-lg leading-none">App Store</p>
                        </div>
                    </button>
                </div>
                <!-- ... existing user avatars ... -->
            </div>

            <div class="app-mockup hidden md:block">
                <!-- SVG/HTML Phone Mockup -->
                <div class="relative mx-auto border-gray-900 dark:border-gray-900 bg-gray-900 border-[14px] rounded-[2.5rem] h-[600px] w-[300px] shadow-2xl">
                    <div class="w-[148px] h-[18px] bg-gray-900 top-0 left-1/2 -translate-x-1/2 rounded-b-[1rem] absolute"></div>
                    <div class="h-[46px] w-[3px] bg-gray-900 absolute -left-[17px] top-[124px] rounded-l-lg"></div>
                    <div class="h-[46px] w-[3px] bg-gray-900 absolute -left-[17px] top-[178px] rounded-l-lg"></div>
                    <div class="h-[64px] w-[3px] bg-gray-900 absolute -right-[17px] top-[142px] rounded-r-lg"></div>
                    <div class="rounded-[2rem] overflow-hidden w-full h-full bg-[#0f172a]">
                        <div class="p-6 space-y-4">
                            <!-- Mockup Content: Midnight Theme -->
                            <div class="flex justify-between items-center">
                                <div class="w-10 h-10 bg-white/10 rounded-full"></div>
                                <div class="w-20 h-4 bg-white/10 rounded-full"></div>
                            </div>
                            <div class="h-32 bg-emerald-900/30 border border-emerald-500/20 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-map-marked-alt text-3xl text-emerald-400"></i>
                            </div>
                            <div class="space-y-2">
                                <div class="w-full h-3 bg-white/10 rounded-full"></div>
                                <div class="w-2/3 h-3 bg-white/10 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Value Propositions -->
    <section id="features" class="py-24 px-6 bg-[#020617]">
        <div class="max-w-7xl mx-auto text-center mb-16 space-y-4">
            <h2 class="text-emerald-500 font-bold uppercase tracking-widest">Kenapa Harus Moutrack?</h2>
            <p class="text-4xl md:text-5xl font-extrabold text-white">Dirancang Untuk Keselamatan.</p>
        </div>

        <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">
            <div class="p-8 rounded-3xl bg-[#1e293b] border border-white/5 hover:border-emerald-500/50 transition group">
                <div class="feature-icon-box group-hover:scale-110 transition">
                    <i class="fas fa-satellite-dish text-2xl text-emerald-400"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Navigasi Offline GPS</h3>
                <p class="text-gray-400 leading-relaxed">Jangan takut hilang sinyal. Download peta topografi lengkap dan navigasikan jalurmu meski tanpa koneksi internet sama sekali.</p>
            </div>

            <div class="p-8 rounded-3xl bg-[#1e293b] border border-white/5 hover:border-emerald-500/50 transition group">
                <div class="feature-icon-box group-hover:scale-110 transition">
                    <i class="fas fa-ticket-alt text-2xl text-orange-400"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Booking Simaksi Cepat</h3>
                <p class="text-gray-400 leading-relaxed">Cek kuota pendakian harian di berbagai gunung Indonesia dan pesan tiket pendakian (Simaksi) langsung dari aplikasi.</p>
            </div>

            <div class="p-8 rounded-3xl bg-[#1e293b] border border-white/5 hover:border-red-500/50 transition group">
                <div class="feature-icon-box group-hover:scale-110 transition">
                    <i class="fas fa-heart-pulse text-2xl text-red-500"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4">Fitur SOS & Ranger</h3>
                <p class="text-gray-400 leading-relaxed">Dalam keadaan darurat, kirimkan sinyal SOS beserta koordinat akuratmu langsung ke basecamp atau pendaki terdekat.</p>
            </div>
        </div>
    </section>

    <!-- Explorer Section -->
    <section id="explore" class="py-24 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-end mb-12 gap-6">
            <div class="space-y-4">
                <h2 class="text-emerald-500 font-bold uppercase tracking-widest">Eksplorasi Tak Terbatas</h2>
                <p class="text-4xl font-extrabold">Destinasi Terpopuler Minggu Ini</p>
            </div>
            <button class="text-emerald-500 font-bold hover:underline">Lihat Semua 300+ Gunung <i class="fas fa-arrow-right ml-2"></i></button>
        </div>

        <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Mountain Card 1 -->
            <div class="mountain-card rounded-3xl overflow-hidden group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> 4.9
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold">Gunung Merbabu</h3>
                            <p class="text-sm text-gray-400"><i class="fas fa-location-dot mr-1"></i> Jawa Tengah</p>
                        </div>
                        <span class="text-xs font-bold text-orange-400 bg-orange-400/10 px-2 py-1 rounded">SEDANG</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-white/10">
                        <p class="text-sm font-semibold text-gray-300">3,142 mdpl</p>
                        <button class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-emerald-500 transition">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mountain Card 2 -->
            <div class="mountain-card rounded-3xl overflow-hidden group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1544839063-40656096531c?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> 4.8
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold">Gunung Gede</h3>
                            <p class="text-sm text-gray-400"><i class="fas fa-location-dot mr-1"></i> Jawa Barat</p>
                        </div>
                        <span class="text-xs font-bold text-emerald-400 bg-emerald-400/10 px-2 py-1 rounded">MUDAH</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-white/10">
                        <p class="text-sm font-semibold text-gray-300">2,958 mdpl</p>
                        <button class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-emerald-500 transition">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mountain Card 3 -->
            <div class="mountain-card rounded-3xl overflow-hidden group">
                <div class="relative h-64 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1559666126-84f389727b9a?auto=format&fit=crop&q=80&w=800" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute top-4 left-4 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold">
                        <i class="fas fa-star text-yellow-500 mr-1"></i> 5.0
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold">Gunung Kerinci</h3>
                            <p class="text-sm text-gray-400"><i class="fas fa-location-dot mr-1"></i> Jambi, Sumatra</p>
                        </div>
                        <span class="text-xs font-bold text-red-400 bg-red-400/10 px-2 py-1 rounded">SULIT</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-white/10">
                        <p class="text-sm font-semibold text-gray-300">3,805 mdpl</p>
                        <button class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-emerald-500 transition">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- App Usage Steps -->
    <section id="how" class="py-24 px-6 bg-[#0f172a]">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            <div class="space-y-8">
                <h2 class="text-4xl font-extrabold">Mulai Petualanganmu dalam 3 Langkah.</h2>
                
                <div class="relative pl-12">
                    <span class="step-number">01</span>
                    <h4 class="text-xl font-bold mb-2">Pilih Destinasi & Cek Kuota</h4>
                    <p class="text-gray-400">Temukan gunung yang ingin kamu daki, cek kondisi cuaca hari ini, dan pastikan kuota pendakian masih tersedia.</p>
                </div>

                <div class="relative pl-12">
                    <span class="step-number">02</span>
                    <h4 class="text-xl font-bold mb-2">Download Peta Offline</h4>
                    <p class="text-gray-400">Pastikan kamu mendownload rute tracking offline untuk navigasi yang aman di jalur tanpa sinyal.</p>
                </div>

                <div class="relative pl-12">
                    <span class="step-number">03</span>
                    <h4 class="text-xl font-bold mb-2">Mulai Tracking & Share</h4>
                    <p class="text-gray-400">Nyalakan tracking, pantau ketinggianmu secara real-time, dan bagikan pencapaianmu ke komunitas.</p>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-sm aspect-[9/16] bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-[3rem] p-1 shadow-2xl overflow-hidden">
                    <div class="w-full h-full bg-[#0f172a] rounded-[2.8rem] flex flex-col items-center justify-center p-8 text-center">
                        <i class="fas fa-circle-check text-6xl text-emerald-500 mb-6"></i>
                        <h3 class="text-2xl font-bold">Siap Mendaki!</h3>
                        <p class="text-gray-400 mt-2">Semua persiapanmu sudah lengkap. Sampai jumpa di puncak!</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Download CTA -->
    <section id="download" class="py-24 px-6">
        <div class="max-w-5xl mx-auto bg-gradient-to-r from-orange-500 to-orange-700 rounded-[3rem] p-12 md:p-20 text-center relative overflow-hidden shadow-2xl">
            <!-- Decorative circle -->
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            
            <h2 class="text-4xl md:text-6xl font-black mb-8 leading-tight">Siap Untuk Puncak <br> Selanjutnya?</h2>
            <p class="text-lg mb-10 text-white/90 max-w-2xl mx-auto">
                Bergabunglah dengan ribuan pendaki lainnya yang sudah merasakan kemudahan dan keamanan mendaki bersama Moutrack. Gratis selamanya.
            </p>
            <div class="flex flex-wrap justify-center gap-6">
                 <a href="https://play.google.com/store/apps/details?id=com.mountrack" target="_blank" rel="noopener" class="bg-white text-orange-600 flex items-center gap-3 px-10 py-5 rounded-2xl font-black hover:scale-105 transition shadow-lg">
                    <i class="fab fa-google-play text-2xl"></i>
                    GOOGLE PLAY
                </a>
                <button class="bg-[#0B2521] text-white flex items-center gap-3 px-10 py-5 rounded-2xl font-black hover:scale-105 transition shadow-lg">
                    <i class="fab fa-apple text-2xl"></i>
                    APP STORE
                </button>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-[#020617] border-t border-white/5 py-12 px-6">
        <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-12 mb-12">
            <div class="space-y-4">
                <div class="flex items-center gap-2 text-2xl font-extrabold tracking-tighter">
                    <i class="fas fa-mountain-sun text-emerald-500"></i>
                    <span>MOUTRACK<span class="text-emerald-500">.</span></span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Aplikasi navigasi dan keselamatan pendakian nomor satu di Indonesia. Kami menjaga langkahmu tetap aman menuju puncak.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="text-gray-400 hover:text-emerald-500 transition text-xl"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-gray-400 hover:text-emerald-500 transition text-xl"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-gray-400 hover:text-emerald-500 transition text-xl"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>
            
            <div>
                <h4 class="font-bold mb-6">Produk</h4>
                <ul class="space-y-4 text-sm text-gray-400 font-medium">
                    <li><a href="#" class="hover:text-emerald-500 transition">Fitur Tracking</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Peta Offline</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">SOS Emergency</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Booking Simaksi</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-6">Gunung</h4>
                <ul class="space-y-4 text-sm text-gray-400 font-medium">
                    <li><a href="#" class="hover:text-emerald-500 transition">Jawa Tengah</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Jawa Timur</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Sumatera</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Papua (Seven Summits)</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-6">Bantuan</h4>
                <ul class="space-y-4 text-sm text-gray-400 font-medium">
                    <li><a href="#" class="hover:text-emerald-500 transition">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-emerald-500 transition">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto pt-12 border-t border-white/5 text-center text-xs text-gray-500 font-bold tracking-widest uppercase">
            &copy; 2024 MOUTRACK INDONESIA. BY ADVENTURE TECH INC.
        </div>
    </footer>

    <script>
        // Reveal animation on scroll
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100');
                    entry.target.classList.remove('opacity-0', 'translate-y-10');
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-10');
            observer.observe(section);
        });
    </script>
</body>
</html>