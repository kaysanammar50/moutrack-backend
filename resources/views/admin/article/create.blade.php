@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <h3 class="fw-bold">✍️ Tulis Artikel Rekomendasi SEO Baru</h3>
    </div>

    <section class="section">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin-article.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Judul Artikel (SEO Target Keyword)</label>
                            <input type="text" name="judul" id="judul_artikel" class="form-control form-control-lg" placeholder="e.g. 7 Rekomendasi Tenda Gunung Tahan Badai Terbaik 2026" required>
                            <div class="mt-1 small text-info">
                                <i class="fas fa-link me-1"></i> Google Auto-Slug URL: <span id="article-slug-preview" class="fw-bold text-success font-mono">7-rekomendasi-tenda-gunung-tahan-badai-terbaik-2026</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Google Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" placeholder="Judul yang muncul di hasil pencarian Google">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Google Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control" placeholder="rekomendasi tenda, tenda naturehike, tenda ultralight">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Google Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="2" placeholder="Ringkasan singkat 1-2 kalimat untuk Google Search Snippet..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Ringkasan Artikel</label>
                            <textarea name="ringkasan" class="form-control" rows="2" placeholder="Ringkasan untuk ditampilkan pada kartu artikel di website..."></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Isi Konten Artikel (HTML / Rich Text)</label>
                            <textarea name="konten_html" class="form-control font-mono" rows="12" placeholder="<p>Tulis artikel lengkap di sini. Widget produk rekomendasi & link affiliate TikTok Shop akan otomatis terpasang secara dynamic...</p>" required></textarea>
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <a href="{{ route('admin-article.index') }}" class="btn btn-light px-4 me-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">Publikasikan Artikel</button>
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
