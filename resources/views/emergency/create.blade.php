@extends('layouts.adventure')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <a href="{{ url('/emergency-toolkit') }}" class="btn btn-outline-secondary mb-3">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
        <h1 class="display-6 fw-bold text-white">Tambah Panduan Baru</h1>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="glass-card p-4">
            <form action="{{ url('/emergency-toolkit/store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-md-8">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Judul Panduan</label>
                        <input type="text" name="judul" class="form-control bg-transparent text-white border-secondary p-3" placeholder="Contoh: Penanganan Hipotermia" required>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Kategori</label>
                        <select name="kategori" class="form-select bg-transparent text-white border-secondary p-3" required>
                            <option value="Pertolongan Pertama" class="bg-dark">Pertolongan Pertama</option>
                            <option value="Survival" class="bg-dark">Survival</option>
                            <option value="Navigasi" class="bg-dark">Navigasi</option>
                            <option value="Umum" class="bg-dark">Umum</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Deskripsi / Prosedur</label>
                        <textarea name="deskripsi" rows="8" class="form-control bg-transparent text-white border-secondary p-3" placeholder="Tuliskan prosedur langkah demi langkah..." required></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Foto Ilustrasi (Optional)</label>
                        <input type="file" name="foto" class="form-control bg-transparent text-white border-secondary p-3">
                    </div>

                    <div class="col-12 mt-5">
                        <button type="submit" class="btn btn-primary bg-safety-orange border-0 px-5 py-3 fw-bold">
                            SIMPAN PANDUAN
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="glass-card p-4">
            <h5 class="text-white mb-4"><i class="fas fa-lightbulb text-warning me-2"></i>Tips Menulis</h5>
            <ul class="text-white-50 small d-flex flex-column gap-3">
                <li>Gunakan bahasa yang **singkat dan jelas**.</li>
                <li>Fokus pada **langkah praktis** yang bisa dilakukan saat panik.</li>
                <li>Panduan ini akan dibaca secara **offline** oleh pendaki di gunung.</li>
                <li>Pastikan kategori sesuai agar mudah dicari di aplikasi.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
