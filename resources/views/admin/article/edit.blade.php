@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <h3 class="fw-bold">✏️ Edit Artikel SEO Rekomendasi</h3>
    </div>

    <section class="section">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin-article.update', $article->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Judul Artikel (SEO Target Keyword)</label>
                            <input type="text" name="judul" id="judul_artikel" class="form-control form-control-lg" value="{{ $article->judul }}" required>
                            <div class="mt-1 small text-info">
                                <i class="fas fa-link me-1"></i> Google Auto-Slug URL: <span id="article-slug-preview" class="fw-bold text-success font-mono">{{ $article->slug }}</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Google Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" value="{{ $article->meta_title }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Google Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" value="{{ $article->meta_keywords }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Google Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2">{{ $article->meta_description }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Ringkasan Artikel</label>
                            <textarea name="ringkasan" class="form-control" rows="2">{{ $article->ringkasan }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Isi Konten Artikel (HTML / Rich Text)</label>
                            <textarea name="konten_html" class="form-control font-mono" rows="12" required>{{ $article->konten_html }}</textarea>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <a href="{{ route('admin-article.index') }}" class="btn btn-light px-4 me-2">Batal</a>
                            <button type="submit" class="btn btn-warning px-5 rounded-pill fw-bold">Perbarui Artikel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@section('scripts')
<script>
    document.getElementById('judul_artikel').addEventListener('input', function() {
        let val = this.value;
        let slug = val.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
        document.getElementById('article-slug-preview').innerText = slug || 'slug-otomatis';
    });
</script>
@endsection
@endsection
