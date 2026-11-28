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
                        <textarea name="deskripsi" id="editor" class="form-control bg-transparent text-white border-secondary p-3" placeholder="Tuliskan prosedur langkah demi langkah..."></textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label text-white-50 small fw-bold text-uppercase">Foto Utama (Banner)</label>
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
                <li>Gunakan fitur **Copy-Paste** dari web, CKEditor akan menjaga format poin-poinnya.</li>
                <li>Gunakan **Heading 2 atau 3** untuk memisahkan tahapan prosedur.</li>
                <li>Fokus pada **langkah praktis** yang bisa dilakukan saat panik.</li>
                <li>Panduan ini akan dibaca secara **offline** oleh pendaki di gunung.</li>
            </ul>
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

