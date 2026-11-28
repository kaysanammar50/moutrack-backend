@extends('layouts.adventure')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row align-items-center">
            <div class="col">
                <h3 class="fw-bold">🎵 Kelola Link Affiliate TikTok & Gear SEO</h3>
                <p class="text-subtitle text-muted">Tambah, edit, dan kelola link referral TikTok Shop, Shopee, & Tokopedia.</p>
            </div>
            <div class="col-auto">
                <a href="{{ route('admin-gear.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus me-2"></i> Tambah Produk Affiliate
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
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Estimasi Harga</th>
                                <th>Link TikTok</th>
                                <th>Marketplace Lain</th>
                                <th>Badge</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gears as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->nama_produk }}</div>
                                    <small class="text-muted">{{ $item->brand }}</small>
                                </td>
                                <td><span class="badge bg-info bg-opacity-10 text-info">{{ $item->category->nama_kategori ?? '-' }}</span></td>
                                <td>Rp {{ number_format($item->harga_estimasi, 0, ',', '.') }}</td>
                                <td>
                                    @if($item->link_tiktok)
                                        <a href="{{ $item->link_tiktok }}" target="_blank" class="btn btn-sm btn-dark text-white rounded-pill px-3">
                                            <i class="fab fa-tiktok text-danger me-1"></i> TikTok Link
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->link_shopee)<span class="badge bg-danger">Shopee</span>@endif
                                    @if($item->link_tokopedia)<span class="badge bg-success">Tokopedia</span>@endif
                                </td>
                                <td>
                                    @if($item->badge)
                                        <span class="badge bg-warning text-dark">{{ $item->badge }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin-gear.edit', $item->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Edit Produk">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin-gear.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Hapus Produk">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada produk affiliate.</td>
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
