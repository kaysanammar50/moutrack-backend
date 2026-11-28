@extends('layouts.user-portal')

@section('title', 'Download Mountrack - Your Smart Hiking Companion')

@section('styles')
<style>
    /* HERO: Vertical Split */
    .download-hero {
        min-height: 100vh;
        background: var(--bg-midnight);
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding-top: 80px;
    }

    .hero-bg-glow {
        position: absolute;
        top: 0; right: 0; width: 60%; height: 100%;
        background: radial-gradient(circle at center, rgba(16, 185, 129, 0.1), transparent 70%);
        z-index: 0;
    }

    /* APP MOCKUP PRESENTATION */
    .phone-showcase {
        position: relative;
        z-index: 2;
    }
    
    .phone-frame-container {
        position: relative;
        z-index: 2;
        perspective: 1000px;
    }
    
    .phone-frame {
        transform: rotateY(-15deg) rotateX(5deg);
        box-shadow: 20px 20px 60px rgba(0,0,0,0.5);
        border-radius: 40px;
        transition: transform 0.5s ease;
    }
    
    .phone-frame:hover {
        transform: rotateY(0) rotateX(0);
    }
    
    /* FEATURE GRID */
    .feature-grid-item {
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 30px;
        height: 100%;
        transition: all 0.3s;
    }
    
    .feature-grid-item:hover {
        background: rgba(255, 255, 255, 0.05);
        border-color: var(--accent-emerald);
        transform: translateY(-5px);
    }

    .feature-icon-lg {
        font-size: 2.5rem;
        margin-bottom: 20px;
        background: -webkit-linear-gradient(45deg, var(--accent-emerald), #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* TESTIMONIALS SCROLL */
    .scrolling-wrapper {
        overflow-x: auto;
        padding-bottom: 20px;
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;  /* Firefox */
    }
    
    .scrolling-wrapper::-webkit-scrollbar {
        display: none;
    }

    .testimonial-card-dark {
        background: rgba(255, 255, 255, 0.02);
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 20px;
        padding: 30px;
        min-width: 300px;
        margin-right: 20px;
    }

    /* DOWNLOAD BUTTONS */
    .btn-store {
        background: white;
        color: #1f2937;
        border-radius: 12px;
        padding: 12px 24px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s;
        border: 2px solid transparent;
        text-decoration: none;
    }
    
    .btn-store:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(255, 255, 255, 0.1);
        color: black;
    }
    
    .store-icon { font-size: 2rem; }
    .store-text { display: flex; flex-direction: column; line-height: 1.2; text-align: left;}
    .store-text small { font-size: 0.7rem; text-transform: uppercase; }
    .store-text span { font-size: 1.1rem; font-weight: 800; }

    .btn-store.disabled {
        background: rgba(255,255,255,0.1);
        color: rgba(255,255,255,0.3);
        cursor: not-allowed;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="download-hero">
    <div class="hero-bg-glow"></div>
    
    <div class="container position-relative z-2">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right">
                <span class="text-success fw-bold text-uppercase letter-spacing-2 mb-3 d-block">Sudah Tersedia</span>
                <h1 class="display-3 fw-bold text-white mb-4">
                    Petualangan dalam <br> Genggaman Anda
                </h1>
                <p class="lead text-gray-400 mb-5">
                    Mountrack adalah pendamping keselamatan utama bagi pendaki Indonesia. Peta offline, sinyal SOS darurat, dan peringatan AI—semuanya dalam satu genggaman.
                </p>

                <!-- Store Buttons -->
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ $playStoreLink }}" class="btn-store">
                        <i class="fab fa-google-play store-icon text-success"></i>
                        <div class="store-text">
                            <small>GET IT ON</small>
                            <span>Google Play</span>
                        </div>
                    </a>
                    <a href="#" class="btn-store disabled">
                        <i class="fab fa-apple store-icon text-white"></i>
                        <div class="store-text">
                            <small>COMING SOON</small>
                            <span>App Store</span>
                        </div>
                    </a>
                </div>
                
                <div class="mt-4 d-flex align-items-center gap-4 text-white-50 small">
                    <span><i class="fas fa-check-circle text-success me-2"></i>Free Forever</span>
                    <span><i class="fas fa-check-circle text-success me-2"></i>No Ads</span>
                    <span><i class="fas fa-wifi text-success me-2"></i>Works Offline</span>
                </div>
            </div>

            <!-- App Mockup 3D -->
            <div class="col-lg-6 text-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="phone-frame-container">
                    <img src="{{ asset('images/homescreen-mockup.png') }}" 
                         onerror="this.src='https://placehold.co/350x700/10b981/white?text=App+Preview'"
                         class="img-fluid phone-frame" 
                         style="max-height: 700px;" 
                         alt="Mountrack App Interface">
                         
                     <!-- Floating Elements -->
                     <div class="position-absolute top-50 start-0 translate-middle-y bg-dark bg-opacity-75 backdrop-blur p-3 rounded-4 border border-secondary shadow-lg text-start" style="transform: translateX(-30px);">
                         <div class="d-flex align-items-center gap-3">
                             <div class="bg-success rounded-circle p-2 text-white"><i class="fas fa-check"></i></div>
                             <div>
                                 <h6 class="text-white mb-0 fw-bold">Safe Return</h6>
                                 <small class="text-success">Verified by AI</small>
                             </div>
                         </div>
                     </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid -->
<section class="py-5" style="background-color: var(--bg-midnight-light);">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold text-white">Why Hikers Switch to Mountrack</h2>
        </div>

        <div class="row g-4">
            @foreach($features as $feature)
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="feature-grid-item text-center">
                    <i class="fas {{ $feature['icon'] }} feature-icon-lg"></i>
                    <h5 class="text-white fw-bold mb-3">{{ $feature['title'] }}</h5>
                    <p class="text-gray-400 mb-0">{{ $feature['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials Horizontal Scroll -->
<section class="py-5 bg-midnight" style="background-color: var(--bg-midnight);">
    <div class="container py-5">
        <h3 class="text-white fw-bold mb-4 px-3 border-start border-4 border-warning">Cerita Komunitas</h3>
        
        <div class="scrolling-wrapper d-flex">
            <!-- Testimonial 1 -->
            <div class="testimonial-card-dark">
                <div class="d-flex text-warning mb-3">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-gray-300 mb-4">"Fitur peta offline-nya sangat akurat. Saya sempat tersesat di Gede Pangrango, tapi berkat Mountrack saya bisa kembali ke jalur dengan cepat."</p>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px;">R</div>
                    <div>
                        <h6 class="text-white mb-0 fw-bold">Rizky Ramadhan</h6>
                        <small class="text-white-50">Gunung Gede Hiker</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-card-dark">
                <div class="d-flex text-warning mb-3">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="text-gray-300 mb-4">"Tombol SOS-nya memberikan ketenangan pikiran buat saya dan keluarga. Fitur wajib buat solo hiker!"</p>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px;">S</div>
                    <div>
                        <h6 class="text-white mb-0 fw-bold">Siti Aminah</h6>
                        <small class="text-white-50">Solo Hiker</small>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="testimonial-card-dark">
                <div class="d-flex text-warning mb-3">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p class="text-gray-300 mb-4">"Komunitasnya sangat aktif. Info kondisi jalur selalu up-to-date. Sangat membantu perencanaan pendakian."</p>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 40px; height: 40px;">B</div>
                    <div>
                        <h6 class="text-white mb-0 fw-bold">Budi Santoso</h6>
                        <small class="text-white-50">Adventure Guide</small>
                    </div>
                </div>
            </div>
            
            <!-- More cards... -->
        </div>
    </div>
</section>

<!-- Final Scan CTA -->
<section class="py-5 bg-gradient-adventure text-center">
    <div class="container py-5">
        <h2 class="text-white fw-bold mb-5">Scan to Install Instantly</h2>
        <div class="bg-white p-4 rounded-4 d-inline-block shadow-lg" data-aos="zoom-in">
            <!-- QR Placeholder -->
            <div style="width: 200px; height: 200px; background: #f8f9fa; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-qrcode fa-5x text-dark"></i>
            </div>
        </div>
        <p class="text-white mb-0 mt-4 fw-bold">Atau cari "Mountrack" di Play Store</p>
    </div>
</section>
@endsection
