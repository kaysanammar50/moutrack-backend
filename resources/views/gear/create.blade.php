@extends('layouts.adventure')
@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('/gear') }}" class="btn btn-outline-light btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h2 page-title text-white mb-0">Tambah Peralatan Baru</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card glass-card">
                <div class="card-body p-4">
                    <form action="{{ url('/gear/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white">Nama Peralatan</label>
                            <input type="text" name="nama_gear" class="form-control bg-dark text-white border-secondary" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Kategori</label>
                            <select name="kategori" class="form-select bg-dark text-white border-secondary" required>
                                <option value="Wajib">Wajib (Harus ada untuk keamanan)</option>
                                <option value="Opsional">Opsional (Pendukung)</option>
                                <option value="Teknis">Teknis (Alat Khusus/Panjat)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Deskripsi / Kegunaan</label>
                            <textarea name="deskripsi" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Icon / Gambar Alat (Opsional)</label>
                            <input type="file" name="icon_url" class="form-control bg-dark text-white border-secondary">
                            <small class="text-white-50">Format: JPG, PNG, SVG. Maks 2MB.</small>
                        </div>

                        <div class="d-grid gap-2 border-top border-secondary pt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Peralatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
