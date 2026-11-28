@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <h3 class="fw-bold">➕ Tambah Produk & Foto Galeri Swipeable</h3>
    </div>

    <section class="section">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <form action="{{ route('admin-gear.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Produk</label>
                            <input type="text" name="nama_produk" id="nama_produk" class="form-control" placeholder="e.g. Eiger Rhino 60L Carrier" required>
                            <div class="mt-1 small text-info">
                                <i class="fas fa-link me-1"></i> Auto-Slug URL: <span id="slug-preview" class="fw-bold text-success font-mono">eiger-rhino-60l-carrier</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Brand / Merk</label>
                            <input type="text" name="brand" class="form-control" placeholder="e.g. Eiger, Naturehike">
                        </div>

                        <!-- Upload Foto Utama & Galeri Swipe -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-image me-1 text-primary"></i> Foto Sampul Utama</label>
                            <input type="file" name="foto_produk" class="form-control" accept="image/*">
                            <small class="text-muted">Format: JPG, PNG, WEBP. Maks 3MB.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-images me-1 text-success"></i> Upload Foto Banyak Sudut (Galeri Swipe)</label>
                            <input type="file" name="foto_galeri[]" class="form-control border-success" accept="image/*" multiple>
                            <small class="text-muted">Pilih beberapa foto sekaligus untuk membuat slider 360° / foto dari segala sisi.</small>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Estimasi Harga (Rp)</label>
                            <input type="number" name="harga_estimasi" class="form-control" placeholder="1250000" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Rating (1.0 - 5.0)</label>
                            <input type="number" step="0.1" name="rating" class="form-control" value="4.9">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Badge Khusus</label>
                            <input type="text" name="badge" class="form-control" placeholder="e.g. Viral di TikTok, Best Overall">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-success"><i class="fas fa-plus-circle me-1"></i> Kelebihan Produk</label>
                            <textarea name="kelebihan" class="form-control" rows="2" placeholder="e.g. Frame aluminium kokoh, backsystem ergonomis"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-danger"><i class="fas fa-minus-circle me-1"></i> Kekurangan Produk</label>
                            <textarea name="kekurangan" class="form-control" rows="2" placeholder="e.g. Agak berat dibanding carrier ultralight"></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Review Singkat</label>
                            <textarea name="review_singkat" class="form-control" rows="2" placeholder="Ulasan ringkas keunggulan produk ini..."></textarea>
                        </div>

                        <!-- Affiliate Link Section -->
                        <div class="col-12 border-top pt-3 mt-3">
                            <h5 class="fw-bold text-primary mb-3"><i class="fab fa-tiktok text-danger me-2"></i>Link Referral Affiliate</h5>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold"><i class="fab fa-tiktok text-dark me-1"></i> Link TikTok Shop Affiliate</label>
                            <input type="url" name="link_tiktok" class="form-control border-danger" placeholder="https://vt.tiktok.com/ZS...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Link Shopee Affiliate</label>
                            <input type="url" name="link_shopee" class="form-control" placeholder="https://shopee.co.id/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Link Tokopedia Affiliate</label>
                            <input type="url" name="link_tokopedia" class="form-control" placeholder="https://tokopedia.com/...">
                        </div>

                        <div class="col-12 mt-4 text-end">
                            <a href="{{ route('admin-gear.index') }}" class="btn btn-light px-4 me-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold">Simpan Produk & Foto</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

@section('scripts')
<script>
    document.getElementById('nama_produk').addEventListener('input', function() {
        let val = this.value;
        let slug = val.toLowerCase()
            .replace(/[^\w\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-');
        document.getElementById('slug-preview').innerText = slug || 'slug-otomatis';
    });
</script>
@endsection
@endsection
