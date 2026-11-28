@extends('layouts.adventure')
@section('title', 'Tambah Edukasi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="text-white mb-4">Tambah Data Edukasi</h3>

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-center mb-1">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Ups! Ada kesalahan:</strong>
                    </div>
                    <ul class="mb-0 ps-4">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/edukasi/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Gunung --</option>
                                    @foreach($gunungs as $gunung)
                                        <option value="{{ $gunung->id }}" class="text-dark">{{ $gunung->nama_gunung }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="kategori" class="form-label text-white">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Kategori --</option>
                                    <option value="ibadah" class="text-dark">Ibadah</option>
                                    <option value="adab" class="text-dark">Adab</option>
                                    <option value="kebersihan" class="text-dark">Kebersihan</option>
                                    <option value="survival" class="text-dark">Survival</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="judul" class="form-label text-white">Judul Edukasi <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control bg-transparent text-white border-secondary" placeholder="Masukkan judul..." required>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label text-white">Deskripsi <span class="text-danger">*</span></label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control bg-transparent text-white border-secondary" rows="5" placeholder="Tuliskan deskripsi edukasi..." required></textarea>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="sumber" class="form-label text-white">Sumber</label>
                                <input type="text" name="sumber" class="form-control bg-transparent text-white border-secondary" placeholder="Misal: Website Kemenparekraf">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="link_video" class="form-label text-white">Link Video (Optional)</label>
                                <input type="text" name="link_video" class="form-control bg-transparent text-white border-secondary" placeholder="URL Video YouTube...">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="foto" class="form-label text-white">Foto (Upload File) <span class="text-danger">*</span></label>
                            <input type="file" name="foto" class="form-control bg-transparent text-white border-secondary" accept="image/*" required>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/edukasi') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-lg px-5">
                                <i class="bi bi-save me-2"></i> Simpan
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
