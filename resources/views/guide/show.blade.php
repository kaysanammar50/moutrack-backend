@extends('layouts.adventure')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Guide</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            border: none;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #3b7ddd, #2c6ac1);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
        }
        .detail-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
        }
        .detail-item:last-child {
            border-bottom: none;
        }
        .rating-stars {
            color: #ffc107;
            font-size: 1.2rem;
        }
        .badge-language {
            background-color: #6f42c1;
            color: white;
        }
        .back-btn {
            border-radius: 8px;
            padding: 0.5rem 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="mb-0"><i class="bi bi-person-badge me-2"></i>Detail Guide</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <i class="bi bi-person-fill text-white" style="font-size: 2.5rem;"></i>
                            </div>
                            <h4 class="mt-3 text-primary">{{ $guide->nama_guide }}</h4>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-sm-3">
                                    <strong><i class="bi bi-telephone-fill text-primary me-2"></i>Kontak:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $guide->kontak }}
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-sm-3">
                                    <strong><i class="bi bi-translate text-primary me-2"></i>Bahasa Dikuasai:</strong>
                                </div>
                                <div class="col-sm-9">
                                    @if($guide->bahasa_dikuasai)
                                        @php
                                            $bahasaList = explode(',', $guide->bahasa_dikuasai);
                                        @endphp
                                        @foreach($bahasaList as $bahasa)
                                            <span class="badge badge-language mb-1 me-1">{{ trim($bahasa) }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-sm-3">
                                    <strong><i class="bi bi-clock-history text-primary me-2"></i>Pengalaman:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $guide->pengalaman }} tahun
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-sm-3">
                                    <strong><i class="bi bi-star-fill text-warning me-2"></i>Rating:</strong>
                                </div>
                                <div class="col-sm-9">
                                    <span class="rating-stars">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $guide->rating)
                                                <i class="bi bi-star-fill"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </span>
                                    <span class="ms-2">{{ $guide->rating }}/5</span>
                                </div>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="row">
                                <div class="col-sm-3">
                                    <strong><i class="bi bi-mountain text-primary me-2"></i>Gunung:</strong>
                                </div>
                                <div class="col-sm-9">
                                    {{ $guide->gunung->nama_gunung ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ url('/guide') }}" class="btn btn-secondary back-btn">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar Guide
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
@endsection
