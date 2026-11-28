@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3 class="text-white fw-bold">{{ __('messages.profile_title') }}</h3>
                <p class="text-subtitle text-muted">Akses pusat kendali identitas Anda</p>
            </div>
        </div>
    </div>

    <section class="section mt-4">
        <div class="row">
            <div class="col-12 col-lg-4">
                {{-- Profile Card --}}
                <div class="card border-0 shadow-lg overflow-hidden" style="background: rgba(17, 34, 64, 0.4); backdrop-filter: blur(10px); border-radius: 20px;">
                    <div class="card-header border-0 pb-0" style="background: linear-gradient(to right, rgba(16, 185, 129, 0.1), rgba(100, 255, 218, 0.1)); height: 100px;">
                    </div>
                    <div class="card-body text-center mt-n5" style="position: relative; z-index: 1;">
                        <div class="avatar-container mb-3" style="margin-top: -50px;">
                            <img src="{{ $user->avatar_url }}" 
                                 alt="Avatar" 
                                 class="rounded-circle border border-4 border-dark shadow-lg" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                        <h4 class="text-white fw-bold mb-1">{{ $user->name ?? $user->username }}</h4>
                        <p class="text-muted small mb-3">{{ '@' . $user->username }}</p>
                        
                        <div class="d-inline-block px-3 py-1 rounded-pill mb-4" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3);">
                            <span class="text-success small fw-bold">
                                <i class="fas fa-shield-alt me-1"></i> {{ strtoupper($user->role) }}
                            </span>
                        </div>

                        <div class="btn-group w-100" role="group">
                             <a href="#" class="btn btn-outline-success btn-sm rounded-start-pill py-2">
                                <i class="fas fa-edit me-1"></i> Edit
                             </a>
                             <form action="{{ route('logout') }}" method="POST" class="d-inline flex-grow-1">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-end-pill py-2 w-100">
                                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                                </button>
                             </form>
                        </div>
                    </div>
                </div>

                {{-- Account Level Info --}}
                <div class="card border-0 shadow-lg mt-4" style="background: rgba(30, 41, 59, 0.4); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.05);">
                    <div class="card-body">
                        <h6 class="text-success fw-bold text-uppercase small mb-3" style="letter-spacing: 1px;">Info Ekspedisi</h6>
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-dark p-2 me-3">
                                <i class="fas fa-medal text-warning"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">{{ __('messages.hiking_level') }}</p>
                                <p class="text-white fw-bold mb-0">PRO EXPLORER</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle bg-dark p-2 me-3">
                                <i class="fas fa-calendar-alt text-success"></i>
                            </div>
                            <div>
                                <p class="text-muted small mb-0">{{ __('messages.member_since') }}</p>
                                <p class="text-white fw-bold mb-0">{{ $user->created_at ? $user->created_at->format('M Y') : 'Unknown' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                {{-- Stats Grid --}}
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <div class="card text-center border-0 shadow-sm" style="background: rgba(17, 34, 64, 0.4); border-radius: 20px;">
                            <div class="card-body p-4">
                                <i class="fas fa-mountain text-success fs-3 mb-2"></i>
                                <h3 class="text-white fw-black mb-0">{{ $stats['climbs'] }}</h3>
                                <p class="text-muted small text-uppercase mb-0" style="font-size: 10px;">{{ __('messages.total_climbs') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card text-center border-0 shadow-sm" style="background: rgba(17, 34, 64, 0.4); border-radius: 20px;">
                            <div class="card-body p-4">
                                <i class="fas fa-star text-warning fs-3 mb-2"></i>
                                <h3 class="text-white fw-black mb-0">{{ $stats['reviews'] }}</h3>
                                <p class="text-muted small text-uppercase mb-0" style="font-size: 10px;">{{ __('messages.total_reviews') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card text-center border-0 shadow-sm" style="background: rgba(17, 34, 64, 0.4); border-radius: 20px;">
                            <div class="card-body p-4">
                                <i class="fas fa-images text-info fs-3 mb-2"></i>
                                <h3 class="text-white fw-black mb-0">{{ $stats['contributions'] }}</h3>
                                <p class="text-muted small text-uppercase mb-0" style="font-size: 10px;">{{ __('messages.total_photos') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Activity Section --}}
                <div class="card mt-4 border-0 shadow-lg" style="background: rgba(17, 34, 64, 0.4); border-radius: 24px;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4">
                        <h5 class="text-white fw-bold">Aktivitas Terkini</h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                         <div class="list-group list-group-flush" style="background: transparent;">
                            <div class="list-group-item bg-transparent text-white border-0 px-0 mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 bg-success bg-opacity-10 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold small">Berhasil masuk sistem keamanan</p>
                                        <p class="text-muted" style="font-size: 11px;">Baru saja</p>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item bg-transparent text-white border-0 px-0">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 bg-primary bg-opacity-10 me-3">
                                        <i class="fas fa-sync-alt text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 fw-semibold small">Menyelaraskan data real-time gunung</p>
                                        <p class="text-muted" style="font-size: 11px;">2 menit yang lalu</p>
                                    </div>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    .fw-black { font-weight: 900; }
    .card:hover {
        transform: translateY(-5px);
        transition: all 0.3s ease;
        border-color: rgba(100, 255, 218, 0.2) !important;
    }
</style>
@endpush
