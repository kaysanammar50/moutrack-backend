@extends('layouts.adventure')
@section('title', 'Tambah Data Gunung')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2 page-title text-white">Tambah Data Gunung</h1>
                <a href="{{ url('/gunung') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">

                    {{-- ALERT BERHASIL --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <div>{{ session('success') }}</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- ALERT ERROR VALIDASI --}}
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <h5 class="alert-heading mb-0">Terjadi Kesalahan!</h5>
                            </div>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ url('/gunung/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="nama" class="form-label text-white">Nama Gunung</label>
                            <input type="text" class="form-control bg-transparent text-white border-secondary" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Gunung Semeru" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="lokasi" class="form-label text-white">Lokasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-secondary text-secondary"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" class="form-control bg-transparent text-white border-secondary" id="lokasi" name="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Jawa Timur" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="tinggi_mdpl" class="form-label text-white">Tinggi (mdpl)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-secondary text-secondary"><i class="fas fa-ruler-vertical"></i></span>
                                    <input type="number" class="form-control bg-transparent text-white border-secondary" id="tinggi_mdpl" name="tinggi" value="{{ old('tinggi') }}" placeholder="Contoh: 3676" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="latitude" class="form-label text-white">Latitude (Titik GPS)</label>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" id="latitude" name="latitude" value="{{ old('latitude') }}" placeholder="Contoh: -0.3891">
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="longitude" class="form-label text-white">Longitude (Titik GPS)</label>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" id="longitude" name="longitude" value="{{ old('longitude') }}" placeholder="Contoh: 100.3421">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label text-white">Status Gunung</label>
                            <select class="form-select bg-transparent text-white border-secondary" id="status" name="status" required>
                                <option value="buka" class="text-dark" {{ old('status') == 'buka' ? 'selected' : '' }}>Buka (Open)</option>
                                <option value="tutup" class="text-dark" {{ old('status') == 'tutup' ? 'selected' : '' }}>Tutup (Closed)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi</label>
                            <textarea class="form-control bg-transparent text-white border-secondary" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan deskripsi singkat tentang gunung ini...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-5">
                            <label for="foto" class="form-label text-white">Upload Foto</label>
                            <input type="file" class="form-control bg-transparent text-white border-secondary @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/*">
                            <small class="text-secondary d-block mt-2">Max size: 50MB | Formats: JPG, PNG, WebP, SVG</small>
                            @error('foto')
                                <div class="invalid-feedback d-block mt-2" style="color: #ff6b6b;">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow-lg">
                                <i class="fas fa-save me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        CKEDITOR.replace('deskripsi', {
            uiColor: '#1E293B',
            language: 'id',
            removePlugins: 'elementspath',
            resize_enabled: false,
            height: 300,
            contentsCss: [
                'body { background-color: #0F172A; color: #F1F5F9; font-family: sans-serif; }',
                'a { color: #10B981; }'
            ]
        });
    });
</script>
@endsection
