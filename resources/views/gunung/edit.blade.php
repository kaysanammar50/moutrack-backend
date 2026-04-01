@extends('layouts.adventure')

@section('title', 'Edit Data Gunung')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2 page-title text-white">Edit Data Gunung</h1>
                <a href="{{ url('/gunung') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/gunung/update/'.$gunungs->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="nama" class="form-label text-white">Nama Gunung</label>
                            <input type="text" class="form-control bg-transparent text-white border-secondary" id="nama" name="nama" value="{{ $gunungs->nama_gunung }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="lokasi" class="form-label text-white">Lokasi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-secondary text-secondary"><i class="fas fa-map-marker-alt"></i></span>
                                    <input type="text" class="form-control bg-transparent text-white border-secondary" id="lokasi" name="lokasi" value="{{ $gunungs->lokasi }}" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="tinggi" class="form-label text-white">Tinggi (mdpl)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-secondary text-secondary"><i class="fas fa-ruler-vertical"></i></span>
                                    <input type="number" class="form-control bg-transparent text-white border-secondary" id="tinggi" name="tinggi" value="{{ $gunungs->tinggi_mdpl }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="latitude" class="form-label text-white">Latitude (Titik GPS)</label>
                                <input type="number" step="any" class="form-control bg-transparent text-white border-secondary" id="latitude" name="latitude" value="{{ $gunungs->latitude }}" placeholder="Contoh: -4.0846">
                                <small class="text-secondary">Format: angka desimal (misal: -4.0846)</small>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="longitude" class="form-label text-white">Longitude (Titik GPS)</label>
                                <input type="number" step="any" class="form-control bg-transparent text-white border-secondary" id="longitude" name="longitude" value="{{ $gunungs->longitude }}" placeholder="Contoh: 137.1866">
                                <small class="text-secondary">Format: angka desimal (misal: 137.1866)</small>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="status" class="form-label text-white">Status Gunung</label>
                            <select class="form-select bg-transparent text-white border-secondary" id="status" name="status" required>
                                <option value="buka" class="text-dark" {{ $gunungs->status == 'buka' ? 'selected' : '' }}>Buka (Open)</option>
                                <option value="tutup" class="text-dark" {{ $gunungs->status == 'tutup' ? 'selected' : '' }}>Tutup (Closed)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi</label>
                            <textarea class="form-control bg-transparent text-white border-secondary" id="deskripsi" name="deskripsi" rows="5">{{ $gunungs->deskripsi }}</textarea>
                        </div>

                        <div class="mb-5">
                            <label for="foto" class="form-label text-white">Foto Saat Ini</label>
                            <div class="mb-3">
                                @if($gunungs->foto)
                                    <img src="{{ asset('storage/'.$gunungs->foto) }}" class="img-thumbnail bg-transparent border-secondary" style="height: 150px; object-fit: cover;">
                                @else
                                    <span class="text-muted fst-italic">Belum ada foto</span>
                                @endif
                            </div>
                            <label for="foto" class="form-label text-white">Ganti Foto (Opsional)</label>
                            <input type="file" class="form-control bg-transparent text-white border-secondary" id="foto" name="foto">
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg shadow-lg text-dark fw-bold">
                                <i class="fas fa-save me-2"></i>Update Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
