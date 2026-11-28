@extends('layouts.adventure')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h6 class="text-safety-orange text-uppercase fw-bold ls-1 mb-1">Detail Guide</h6>
                    <h2 class="text-white fw-bold mb-0">{{ $guide->nama_guide }}</h2>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ url('/guide') }}" class="btn btn-outline-light border-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <a href="{{ url('/guide/'.$guide->id.'/edit') }}" class="btn btn-warning text-dark fw-bold rounded-pill px-4">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                </div>
            </div>

            <div class="glass-card">
                <div class="card-body p-5">
                    <div class="text-center mb-5">
                        <div class="bg-safety-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-user-tie text-dark" style="font-size: 3rem;"></i>
                        </div>
                        <h3 class="text-white fw-bold mb-1">{{ $guide->nama_guide }}</h3>
                        <div class="text-warning fs-5">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $guide->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                            <span class="ms-2 text-white-50 fs-6">({{ $guide->rating }}/5)</span>
                        </div>
                    </div>

                    <div class="row g-4 border-top border-secondary pt-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-dark bg-opacity-50 rounded p-3 me-3 border border-secondary text-info">
                                    <i class="fas fa-phone-alt fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-1">Kontak WhatsApp / Telp</h6>
                                    <p class="text-white fw-bold fs-5 mb-0">{{ $guide->kontak }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-dark bg-opacity-50 rounded p-3 me-3 border border-secondary text-success">
                                    <i class="fas fa-clock fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-1">Pengalaman</h6>
                                    <p class="text-white fw-bold fs-5 mb-0">{{ $guide->pengalaman }} Tahun</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-dark bg-opacity-50 rounded p-3 me-3 border border-secondary text-safety-orange">
                                    <i class="fas fa-language fs-4 text-dark"></i>
                                </div>
                                <div>
                                    <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-1">Bahasa Dikuasai</h6>
                                    <div>
                                        @if($guide->bahasa_dikuasai)
                                            @php
                                                $bahasaList = explode(',', $guide->bahasa_dikuasai);
                                            @endphp
                                            @foreach($bahasaList as $bahasa)
                                                <span class="badge bg-secondary text-white border border-secondary mb-1 me-1 px-3 py-2 rounded-pill">{{ trim($bahasa) }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-white-50 fst-italic">-</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-dark bg-opacity-50 rounded p-3 me-3 border border-secondary text-primary">
                                    <i class="fas fa-mountain fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="text-white-50 text-uppercase fw-bold small ls-1 mb-1">Gunung Operasional</h6>
                                    <p class="text-white fw-bold fs-5 mb-0">{{ $guide->gunung->nama_gunung ?? 'Tidak terikat gunung tertentu' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
