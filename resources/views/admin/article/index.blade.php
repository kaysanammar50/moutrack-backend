@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="fw-bold">📝 Kelola Artikel SEO & Rekomendasi</h3>
                <p class="text-subtitle text-muted">Buat dan publikasikan artikel SEO untuk kata kunci alat gunung.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin-article.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i> Tulis Artikel Baru
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    </div>
    @endif

    <section class="section">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Artikel</th>
                                <th>Meta Description (SEO)</th>
                                <th>Dibaca</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($articles as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->judul }}</div>
                                    <small class="text-muted">/rekomendasi/{{ $item->slug }}</small>
                                </td>
                                <td><small class="text-muted">{{ Str::limit($item->meta_description, 60) }}</small></td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">{{ $item->views_count }} views</span></td>
                                <td><span class="badge bg-success">Published</span></td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin-article.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit Artikel">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin-article.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus Artikel">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada artikel SEO.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
