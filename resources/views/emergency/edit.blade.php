@extends('layouts.adventure')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <a href="{{ url('/emergency-toolkit') }}" class="btn btn-outline-secondary mb-3">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <h1 class="display-6 fw-bold text-white">Edit Panduan</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <form action="{{ url('/emergency-toolkit/update/'.$guide->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-8">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Judul Panduan</label>
                        <input type="text" name="judul" class="form-control bg-transparent text-white border-secondary p-3" value="{{ $guide->judul }}" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Kategori</label>
                        <select name="kategori" class="form-select bg-transparent text-white border-secondary p-3" required>
                            <option value="Pertolongan Pertama" {{ $guide->kategori == 'Pertolongan Pertama' ? 'selected' : '' }} class="bg-dark">Pertolongan Pertama</option>
                            <option value="Survival" {{ $guide->kategori == 'Survival' ? 'selected' : '' }} class="bg-dark">Survival</option>
                            <option value="Navigasi" {{ $guide->kategori == 'Navigasi' ? 'selected' : '' }} class="bg-dark">Navigasi</option>
                            <option value="Umum" {{ $guide->kategori == 'Umum' ? 'selected' : '' }} class="bg-dark">Umum</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Deskripsi / Prosedur</label>
                        <textarea name="deskripsi" rows="8" class="form-control bg-transparent text-white border-secondary p-3" required>{{ $guide->deskripsi }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Foto Ilustrasi (Ganti jika perlu)</label>
                        @if($guide->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$guide->foto) }}" alt="Current Photo" style="width: 100px; border-radius: 8px;">
                            </div>
                        @endif
                        <input type="file" name="foto" class="form-control bg-transparent text-white border-secondary p-3">
                    </div>

                    <div class="col-12 mt-5">
                        <button type="submit" class="btn btn-primary bg-safety-orange border-0 px-5 py-3 fw-bold">
                            SIMPAN PERUBAHAN
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
