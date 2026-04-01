@extends('layouts.adventure')

@section('content')
<div class="container">
    <h2>Detail Edukasi</h2>

    <div class="card mt-3">
        <div class="card-body">
            {{-- Judul Edukasi --}}
            <h4>{{ $edukasis->judul }}</h4>
            
            {{-- Gunung terkait --}}
            <p><b>Gunung:</b> {{ $edukasis->gunung->nama_gunung ?? '-' }}</p>
              {{-- Fungsi kecil untuk memecah paragraf panjang jadi list --}}
    @php
        function splitToList($text) {
            // Pecah kalimat berdasarkan titik diikuti huruf besar
            return preg_split('/(?<=[.])\s+(?=[A-Z])/u', $text);
        }
    @endphp
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="text-safety-orange text-uppercase fw-bold ls-1 mb-1">Detail Edukasi</h6>
                    <h2 class="text-white fw-bold mb-0">{{ $edukasis->judul }}</h2>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/edukasi') }}" class="btn btn-outline-light border-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ url('/edukasi/edit/'.$edukasis->id) }}" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                </div>
            </div>

            <!-- Content Card -->
            <div class="glass-card overflow-hidden">
                <!-- Image Section -->
                @if($edukasis->foto)
                <div class="position-relative" style="height: 300px;">
                    <img src="{{ asset('storage/' . $edukasis->foto) }}" class="w-100 h-100 object-fit-cover" alt="{{ $edukasis->judul }}">
                    <div class="position-absolute bottom-0 start-0 w-100 p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);">
                        <span class="badge bg-safety-orange text-dark fw-bold fs-6 mb-2">{{ ucfirst($edukasis->kategori) }}</span>
                        <div class="d-flex align-items-center text-white-50 small">
                            <i class="fas fa-calendar-alt me-2"></i> {{ $edukasis->created_at->format('d M Y') }}
                            <span class="mx-2">•</span>
                            <i class="fas fa-user-edit me-2"></i> Admin
                        </div>
                    </div>
                </div>
                @endif

                <!-- Body Section -->
                <div class="p-5">
                    <!-- Deskripsi -->
                    <div class="text-white mb-5" style="line-height: 1.8; font-size: 1.1rem;">
                        {!! nl2br(e($edukasis->deskripsi)) !!}
                    </div>

                    <div class="row g-4 border-top border-secondary pt-4 mt-5">
                        <div class="col-md-6">
                            <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-3">Terkait Gunung</h6>
                            @if($edukasis->gunung)
                                <div class="d-flex align-items-center bg-dark bg-opacity-50 p-3 rounded border border-secondary">
                                    <div class="bg-safety-orange rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-mountain text-dark"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-white fw-bold mb-0">{{ $edukasis->gunung->nama_gunung }}</h6>
                                        <small class="text-white-50">{{ $edukasis->gunung->lokasi }}</small>
                                    </div>
                                </div>
                            @else
                                <span class="text-danger fst-italic">Tidak ada data gunung terkait.</span>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-3">Media & Sumber</h6>
                            <div class="d-flex flex-column gap-2">
                                @if($edukasis->link_video)
                                    <a href="{{ $edukasis->link_video }}" target="_blank" class="btn btn-outline-danger w-100 text-start">
                                        <i class="fab fa-youtube me-2"></i> Tonton Video Edukasi
                                    </a>
                                @endif
                                
                                @if($edukasis->sumber)
                                    <div class="text-white-50 small">
                                        <i class="fas fa-link me-2 text-info"></i> Sumber: <span class="text-white">{{ $edukasis->sumber }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection