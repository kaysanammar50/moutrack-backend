@extends('layouts.adventure')

@section('content')
<!-- Include CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<style>
    .ck-editor__editable {
        min-height: 400px;
        background-color: rgba(0,0,0,0.2) !important;
        color: white !important;
    }
    .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
        border-color: #444 !important;
    }
    .ck.ck-toolbar {
        background-color: #222 !important;
        border-color: #444 !important;
    }
    .ck.ck-button {
        color: #ddd !important;
    }
    .ck.ck-button:hover {
        background: #333 !important;
    }
    .ck.ck-button.ck-on {
        background: #444 !important;
        color: #fff !important;
    }
</style>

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
                        <textarea name="deskripsi" id="editor" class="form-control bg-transparent text-white border-secondary p-3">{{ $guide->deskripsi }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Foto Utama (Ganti jika perlu)</label>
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

<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo' ],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' }
                ]
            }
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection

