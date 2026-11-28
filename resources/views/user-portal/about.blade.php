@extends('layouts.user-portal')

@section('title', 'Tentang Kami - Mountrack')

@section('styles')
<style>
    /* HERO: Dark & Premium */
    .about-hero {
        position: relative;
        background: var(--bg-midnight);
        min-height: 60vh;
        display: flex;
        align-items: center;
        overflow: hidden;
    }

    .about-hero-bg {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.15), transparent 50%),
                    radial-gradient(circle at bottom left, rgba(6, 182, 212, 0.1), transparent 50%);
        z-index: 1;
    }
    
    .grid-overlay {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background-image: linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
        background-size: 50px 50px;
        z-index: 1;
    }

    /* STATS STRIP */
    .stats-strip {
        background: rgba(255, 255, 255, 0.02);
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(10px);
    }
    
    .stat-item h2 { color: white; }
    .stat-item p { color: var(--accent-emerald); }

    /* STORY SECTION */
    .story-card {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 24px;
        padding: 40px;
        position: relative;
        overflow: hidden;
    }
    
    .story-card p {
        color: var(--gray-300);
        font-size: 1.1rem;
        line-height: 1.8;
    }
    
    .feature-check {
        color: white;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .feature-check i {
        color: var(--accent-emerald);
    }

    /* TEAM / TECH SECTION */
    .tech-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--accent-emerald);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .tech-item h5 { color: white; }
    .tech-item p { color: var(--gray-400); }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="about-hero">
    <div class="about-hero-bg"></div>
    <div class="grid-overlay"></div>
    
    <div class="container position-relative z-2 text-center">
        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill mb-4" data-aos="fade-down">
            Our Mission
        </span>
        <h1 class="display-2 fw-bold text-white mb-4 font-heading" data-aos="fade-up">
            Safety First,<br>
            <span class="text-gradient-emerald">Adventure Always</span>
        </h1>
        <p class="lead text-gray-400 mx-auto" style="max-width: 700px; font-size: 1.25rem;" data-aos="fade-up" data-aos-delay="100">
            Mountrack menggabungkan kecerdasan buatan dan kearifan lokal komunitas pendaki.
            Misi kami sederhana: Memastikan setiap pendaki pulang dengan selamat.
        </p>
    </div>
</section>

<!-- Stats Counter -->
<section class="stats-strip py-5">
    <div class="container">
        <div class="row g-4 text-center divide-x">
            <div class="col-md-3 stat-item" data-aos="fade-up" data-aos-delay="0">
                <h2 class="display-4 fw-bold">{{ number_format($stats['total_users']) }}+</h2>
                <p class="text-uppercase small fw-bold letter-spacing-1 mb-0">Pendaki Terdaftar</p>
            </div>
            <div class="col-md-3 stat-item" data-aos="fade-up" data-aos-delay="100">
                <h2 class="display-4 fw-bold">{{ $stats['total_mountains'] }}</h2>
                <p class="text-uppercase small fw-bold letter-spacing-1 mb-0">Gunung Terdata</p>
            </div>
            <div class="col-md-3 stat-item" data-aos="fade-up" data-aos-delay="200">
                <h2 class="display-4 fw-bold text-success">{{ number_format($stats['total_photos']) }}+</h2>
                <p class="text-uppercase small fw-bold letter-spacing-1 mb-0">Foto Komunitas</p>
            </div>
            <div class="col-md-3 stat-item" data-aos="fade-up" data-aos-delay="300">
                <h2 class="display-4 fw-bold text-info">{{ number_format($stats['successful_hikes']) }}+</h2>
                <p class="text-uppercase small fw-bold letter-spacing-1 mb-0">Pendakian Selesai</p>
            </div>
        </div>
    </div>
</section>

<!-- The Story -->
<section class="py-5 bg-midnight" style="background-color: var(--bg-midnight);">
    <div class="container py-5">
        <div class="row align-items-center g-5 mb-5 pb-5 border-bottom border-light border-opacity-10">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-success opacity-10 rounded-4" style="transform: rotate(-3deg); filter: blur(20px);"></div>
                    <img src="https://images.unsplash.com/photo-1516939884455-1445c8652f83?ixlib=rb-1.2.1&auto=format&fit=crop&w=1000&q=80" 
                         class="img-fluid rounded-4 shadow-lg position-relative z-1 border border-secondary" 
                         alt="Our Story">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="ps-lg-4">
                    <h2 class="display-5 fw-bold text-white mb-4">Lahir dari Kebutuhan</h2>
                    <p class="text-gray-300 lead mb-4">
                        Indonesia memiliki ratusan gunung api yang indah namun menantang. Sayangnya, setiap tahun masih terjadi kecelakaan akibat kurangnya informasi dan persiapan.
                    </p>
                    <p class="text-gray-400 mb-5">
                        Mountrack hadir sebagai jembatan. Dengan memanfaatkan AI untuk prediksi risiko dan integrasi SAR real-time, kami bukan sekadar aplikasi peta—kami adalah <span class="text-white fw-bold">teman perjalanan (lifeline)</span> Anda.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-4">
                        <div class="feature-check">
                            <i class="fas fa-check-circle"></i> Smart Tracking
                        </div>
                        <div class="feature-check">
                            <i class="fas fa-check-circle"></i> Offline First
                        </div>
                        <div class="feature-check">
                            <i class="fas fa-check-circle"></i> Community Driven
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row align-items-center g-5 pt-4">
            <div class="col-lg-6 order-lg-2" data-aos="fade-left">
                <div class="position-relative">
                    <div class="position-absolute top-0 start-0 w-100 h-100 bg-info opacity-10 rounded-4" style="transform: rotate(3deg); filter: blur(20px);"></div>
                    <div class="story-card text-center d-flex align-items-center justify-content-center" style="min-height: 400px;">
                        <div class="position-relative z-1">
                            <i class="fas fa-server fa-5x text-secondary opacity-25 mb-4"></i>
                            <h4 class="text-white fw-bold">AI Processing Unit</h4>
                            <p class="text-white-50 small mb-0">Analyzing 1M+ data points daily</p>
                        </div>
                        
                        <!-- Animated circles background -->
                        <div class="position-absolute top-50 start-50 translate-middle border border-white opacity-5 rounded-circle" style="width: 300px; height: 300px;"></div>
                        <div class="position-absolute top-50 start-50 translate-middle border border-white opacity-5 rounded-circle" style="width: 500px; height: 500px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1" data-aos="fade-right">
                <div class="pe-lg-4">
                    <h2 class="display-5 fw-bold text-white mb-4">Didukung Teknologi Canggih</h2>
                    <p class="text-gray-300 lead mb-5">
                        Backend kami memproses jutaan titik data untuk memprediksi perubahan cuaca ekstrim, mendeteksi pola kelelahan pendaki, dan memberikan peringatan dini.
                    </p>
                    
                    <div class="d-flex align-items-start gap-4 mb-4 tech-item">
                        <div class="tech-icon-box flex-shrink-0">
                            <i class="fas fa-satellite"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Satellite Integration</h5>
                            <p class="small mb-0">Pelacakan GPS presisi tinggi bahkan di area blindspot tanpa sinyal seluler.</p>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-start gap-4 tech-item">
                        <div class="tech-icon-box flex-shrink-0">
                            <i class="fas fa-brain"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Neural Risk Analysis</h5>
                            <p class="small mb-0">AI yang belajar dari data historis kecelakaan untuk pencegahan proaktif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-5 mb-5 position-relative overflow-hidden">
    <div class="container text-center py-5 position-relative z-2">
        <h2 class="display-4 fw-bold text-white mb-4">Jadilah Bagian dari Solusi</h2>
        <p class="lead text-white-50 mb-5 w-75 mx-auto">
            Bergabunglah dengan gerakan pendakian aman. Download Mountrack hari ini.
        </p>
        <a href="{{ route('user-portal.download') }}" class="btn btn-primary btn-lg px-5 py-3 rounded-pill fw-bold shadow-lg pulse-animation" style="background: var(--accent-emerald); border:none; color: #064e3b;">
            <i class="fab fa-google-play me-2"></i> Get the App
        </a>
    </div>
</section>
@endsection
