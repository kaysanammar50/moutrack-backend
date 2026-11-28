@extends('layouts.adventure')
@section('content')
<div class="container-fluid">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ url('/gear') }}" class="btn btn-outline-light btn-sm me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h2 page-title text-white mb-0">Edit Peralatan</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card glass-card">
                <div class="card-body p-4">
                    <form action="{{ url('/gear/update/'.$gear->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-white">Nama Peralatan</label>
                            <input type="text" name="nama_gear" class="form-control bg-dark text-white border-secondary" value="{{ $gear->nama_gear }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Kategori</label>
                            <select name="kategori" class="form-select bg-dark text-white border-secondary" required>
                                <option value="Wajib" {{ $gear->kategori == 'Wajib' ? 'selected' : '' }}>Wajib (Harus ada untuk keamanan)</option>
                                <option value="Opsional" {{ $gear->kategori == 'Opsional' ? 'selected' : '' }}>Opsional (Pendukung)</option>
                                <option value="Teknis" {{ $gear->kategori == 'Teknis' ? 'selected' : '' }}>Teknis (Alat Khusus/Panjat)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Deskripsi / Kegunaan</label>
                            <textarea name="deskripsi" class="form-control bg-dark text-white border-secondary" rows="3">{{ $gear->deskripsi }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Icon / Gambar Alat (Kosongkan jika tidak diubah)</label>
                            <input type="file" name="icon_url" class="form-control bg-dark text-white border-secondary">
                            @if($gear->icon_url)
                                <div class="mt-2">
                                    <small class="text-white-50 d-block mb-1">Icon saat ini:</small>
                                    <img src="{{ asset('storage/' . $gear->icon_url) }}" alt="Icon" style="height: 50px;" class="rounded border border-secondary p-1">
                                </div>
                            @endif
                        </div>

                        <div class="d-grid gap-2 border-top border-secondary pt-4">
                            <button type="submit" class="btn btn-warning text-dark">
                                <i class="bi bi-save"></i> Perbarui Peralatan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
