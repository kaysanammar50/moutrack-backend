@extends('layouts.adventure')
@section('title', 'Edit Edukasi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-white">Edit Data Edukasi</h3>
                <a href="{{ url('/edukasi') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>

            {{-- Alert --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/edukasi/update/'.$edukasis->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Gunung --</option>
                                    @foreach($gunungs as $gunung)
                                        <option value="{{ $gunung->id }}" class="text-dark" {{ $edukasis->gunung_id == $gunung->id ? 'selected' : '' }}>
                                            {{ $gunung->nama_gunung }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="kategori" class="form-label text-white">Kategori</label>
                                <select name="kategori" id="kategori" class="form-select bg-transparent text-white border-secondary">
                                    <option value="" class="text-dark">-- Pilih Kategori --</option>
                                    <option value="ibadah" class="text-dark" {{ $edukasis->kategori == 'ibadah' ? 'selected' : '' }}>Ibadah</option>
                                    <option value="adab" class="text-dark" {{ $edukasis->kategori == 'adab' ? 'selected' : '' }}>Adab</option>
                                    <option value="kebersihan" class="text-dark" {{ $edukasis->kategori == 'kebersihan' ? 'selected' : '' }}>Kebersihan</option>
                                    <option value="survival" class="text-dark" {{ $edukasis->kategori == 'survival' ? 'selected' : '' }}>Survival</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="judul" class="form-label text-white">Judul Edukasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-transparent text-white border-secondary" id="judul" name="judul" value="{{ $edukasis->judul }}" required>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi</label>
                            <textarea class="form-control bg-transparent text-white border-secondary" id="deskripsi" name="deskripsi" rows="5">{{ $edukasis->deskripsi }}</textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="sumber" class="form-label text-white">Sumber</label>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" id="sumber" name="sumber" value="{{ $edukasis->sumber }}">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="link_video" class="form-label text-white">Link Video</label>
                                <input type="text" class="form-control bg-transparent text-white border-secondary" id="link_video" name="link_video" value="{{ $edukasis->link_video }}">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label text-white">Foto</label>
                            <div class="row align-items-center">
                                <div class="col-md-3 mb-2">
                                    @if($edukasis->foto)
                                        <img src="{{ asset('storage/'.$edukasis->foto) }}" class="img-thumbnail bg-transparent border-secondary" style="max-height: 120px; object-fit: cover;">
                                        <div class="small text-muted mt-1">Foto saat ini</div>
                                    @else
                                        <span class="text-muted fst-italic">Belum ada foto</span>
                                    @endif
                                </div>
                                <div class="col-md-9">
                                     <input class="form-control bg-transparent text-white border-secondary" type="file" id="foto" name="foto" accept="image/*">
                                     <div class="form-text text-white-50">Upload foto baru untuk mengganti.</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-warning shadow-lg px-5 text-dark fw-bold">
                                <i class="bi bi-save me-2"></i> Update Data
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