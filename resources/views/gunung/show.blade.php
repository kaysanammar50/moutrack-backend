@extends('layouts.adventure')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">Detail Gunung</h2>
        <a href="{{ url('/gunung') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- GLASS CARD WRAPPER -->
    <div class="card shadow-sm border-0 glass-card">
        <div class="card-body p-4">

            <!-- =================== NAV TABS =================== -->
            <ul class="nav nav-tabs border-secondary mb-4" id="gunungTab" role="tablist">
                <li class="nav-item"><a class="nav-link active text-white" id="info-tab" data-bs-toggle="tab" href="#info" role="tab">Informasi</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="jalur-tab" data-bs-toggle="tab" href="#jalur" role="tab">Jalur</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="guide-tab" data-bs-toggle="tab" href="#guide" role="tab">Guide</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="edukasi-tab" data-bs-toggle="tab" href="#edukasi" role="tab">Edukasi</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="kondisi-tab" data-bs-toggle="tab" href="#kondisi" role="tab">Kondisi</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="aturan-tab" data-bs-toggle="tab" href="#aturan" role="tab">Aturan</a></li>
                <li class="nav-item"><a class="nav-link text-white" id="foto-tab" data-bs-toggle="tab" href="#foto" role="tab">Foto</a></li>
            </ul>

            <div class="tab-content" id="gunungTabContent">

                {{-- ================== INFORMASI ================== --}}
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <div class="row mb-4">
                        {{-- Kolom Kiri: Foto Utama --}}
                        <div class="col-lg-5 mb-3">
                             @if($gunungs->foto)
                                <img src="{{ $gunungs->foto_url }}" 
                                     class="img-fluid rounded shadow w-100 object-fit-cover border border-secondary"
                                     style="height: 300px;"
                                     onerror="this.onerror=null;this.src='{{ asset('images/default-mountain.jpg') }}'; this.parentElement.innerHTML='<div class=\'bg-dark rounded d-flex align-items-center justify-content-center text-secondary border border-secondary\' style=\'height: 300px;\'><i class=\'fas fa-image fa-3x\'></i><p class=\'ms-2 mb-0\'>Image not available</p></div>'">
                            @else
                                <div class="bg-dark rounded d-flex align-items-center justify-content-center text-secondary border border-secondary" style="height: 300px;">
                                    <i class="fas fa-image fa-3x"></i>
                                </div>
                            @endif
                        </div>
                        
                        {{-- Kolom Kanan: Data Utama --}}
                        <div class="col-lg-7">
                            <h2 class="text-safety-orange fw-bold mb-3">{{ $gunungs->nama_gunung }}</h2>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="p-3 rounded glass-card border border-secondary text-center h-100">
                                        <i class="fas fa-ruler-vertical text-warning fs-4 mb-2"></i>
                                        <h5 class="text-white mb-0">{{ $gunungs->tinggi_mdpl }}</h5>
                                        <small class="text-white-50">mdpl</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded glass-card border border-secondary text-center h-100">
                                        <i class="fas fa-map-marker-alt text-danger fs-4 mb-2"></i>
                                        <h5 class="text-white mb-0">{{ $gunungs->lokasi }}</h5>
                                        <small class="text-white-50">Lokasi</small>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-light btn-sm" disabled>
                                    <i class="fas fa-clock me-1"></i> Terakhir update: {{ $gunungs->updated_at->diffForHumans() }}
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Baris Baru: Deskripsi Full Width --}}
                    <div class="row">
                        <div class="col-12">
                            <div class="p-4 rounded glass-card border border-secondary">
                                <h4 class="text-white mb-3"><i class="fas fa-align-left me-2 text-info"></i>Deskripsi & Informasi</h4>
                                <div class="text-white opacity-90 lh-lg mb-0 text-justify">
                                    {!! \Illuminate\Support\Str::markdown($gunungs->deskripsi) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ================== JALUR ================== --}}
                <div class="tab-pane fade" id="jalur" role="tabpanel">
                    @if($gunungs->jalurs->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($gunungs->jalurs as $jalur)
                                <div class="list-group-item bg-transparent border-secondary text-white">
                                    <div class="d-flex w-100 justify-content-between mb-2">
                                        <h5 class="mb-1 text-safety-orange">{{ $jalur->nama_jalur }}</h5>
                                        <small class="text-secondary">{{ $jalur->estimasi_waktu }}</small>
                                    </div>
                                    <div class="mb-2 opacity-75">
                                        {!! \Illuminate\Support\Str::markdown($jalur->deskripsi ?? '') !!}
                                    </div>
                                    
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-secondary">{{ $jalur->tingkat_kesulitan }}</span>
                                    </div>

                                    @if($jalur->foto_peta)
                                        <img src="{{ asset('storage/' . $jalur->foto_peta) }}" class="img-fluid rounded mt-3 border border-secondary" style="max-height: 200px;">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted fst-italic">Belum ada jalur untuk gunung ini.</p>
                    @endif
                </div>

                {{-- ================== GUIDE ================== --}}
                <div class="tab-pane fade" id="guide" role="tabpanel">
                    @if($gunungs->guides->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover text-white">
                                <thead>
                                    <tr class="border-secondary">
                                        <th class="text-white bg-transparent">Nama</th>
                                        <th class="text-white bg-transparent">Kontak</th>
                                        <th class="text-white bg-transparent">Bahasa</th>
                                        <th class="text-white bg-transparent">Pengalaman</th>
                                        <th class="text-white bg-transparent">Rating</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gunungs->guides as $guide)
                                        <tr class="border-secondary">
                                            <td class="text-white">{{ $guide->nama_guide }}</td>
                                            <td class="text-white">{{ $guide->kontak }}</td>
                                            <td class="text-white">{{ $guide->bahasa_dikuasai }}</td>
                                            <td class="text-white">{{ Str::limit($guide->pengalaman, 50) }}</td>
                                            <td class="text-warning"><i class="fas fa-star me-1"></i>{{ $guide->rating }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted fst-italic">Belum ada guide.</p>
                    @endif
                </div>

                {{-- ================== EDUKASI ================== --}}
                <div class="tab-pane fade" id="edukasi" role="tabpanel">
                    @if($gunungs->edukasis->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($gunungs->edukasis as $edukasi)
                                <div class="list-group-item bg-transparent border-secondary text-white">
                                    <h5 class="text-safety-orange">{{ $edukasi->judul }}</h5>
                                    <div class="opacity-75">
                                        {!! \Illuminate\Support\Str::markdown($edukasi->deskripsi ?? '') !!}
                                    </div>
                                    @if($edukasi->foto)
                                        <img src="{{ asset('storage/' . $edukasi->foto) }}" class="img-fluid rounded mt-2 border border-secondary" style="max-width:200px;">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted fst-italic">Belum ada edukasi.</p>
                    @endif
                </div>

                {{-- ================== KONDISI ================== --}}
                <div class="tab-pane fade" id="kondisi" role="tabpanel">
                    @if($gunungs->kondisis->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($gunungs->kondisis as $kondisi)
                                <li class="list-group-item bg-transparent border-secondary text-white">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1"><strong class="text-secondary">Gunung:</strong> {{ $kondisi->gunung->nama_gunung ?? '-' }}</p>
                                            <p class="mb-1"><strong class="text-secondary">Jalur:</strong> {{ $kondisi->jalur->nama_jalur ?? '-' }}</p>
                                            <p class="mb-1"><strong class="text-secondary">Tanggal:</strong> {{ $kondisi->created_at->format('d M Y H:i') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                             <p class="mb-1"><strong class="text-secondary">Kondisi:</strong> {{ $kondisi->kondisi }}</p>
                                            <p class="mb-1"><strong class="text-secondary">Sumber Air:</strong> {{ $kondisi->sumber ?? 'Tidak ada' }}</p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted fst-italic">Belum ada data kondisi.</p>
                    @endif
                </div>

                {{-- ================== ATURAN ================== --}}
                <div class="tab-pane fade" id="aturan" role="tabpanel">
                    @if($gunungs->aturans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover text-white align-middle">
                                <thead>
                                    <tr class="border-secondary">
                                        <th class="text-white bg-transparent" style="width: 70%;">Aturan</th>
                                        <th class="text-white bg-transparent">Biaya</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gunungs->aturans as $aturan)
                                        <tr class="border-secondary">
                                            <td class="text-white">
                                                {!! \Illuminate\Support\Str::markdown($aturan->aturan) !!}
                                            </td>
                                            <td class="text-white-50 fw-bold">{{ 'Rp ' . number_format($aturan->biaya, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted fst-italic">Belum ada aturan.</p>
                    @endif
                </div>

                {{-- ================== FOTO ================== --}}
                <div class="tab-pane fade" id="foto" role="tabpanel">
                    @if($gunungs->photos->count() > 0)
                        <div class="row">
                            @foreach($gunungs->photos as $photo)
                                <div class="col-6 col-sm-4 col-md-3 mb-3">
                                    <div class="card bg-transparent border border-secondary shadow-sm h-100">
                                        <img 
                                            src="{{ asset('storage/' . $photo->photo_path) }}" 
                                            alt="Foto {{ $gunungs->nama_gunung }}" 
                                            class="card-img-top photo-thumb" 
                                            role="button"
                                            loading="lazy"
                                            data-image="{{ asset('storage/' . $photo->photo_path) }}"
                                            data-caption="{{ e($photo->caption) }}"
                                            style="object-fit:cover; height:160px;">
                                        <div class="card-body p-2 d-flex align-items-center justify-content-center">
                                            <p class="card-text small text-center mb-0 text-white-50">
                                                {{ Str::limit($photo->caption ?? 'Tanpa keterangan', 40) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted fst-italic">Belum ada foto untuk gunung ini.</p>
                    @endif
                </div>

            </div> <!-- end tab-content -->
        </div>
    </div>

    <!-- ================== MODAL PREVIEW FOTO ================== -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark border-secondary text-white">
                <div class="modal-body text-center p-0">
                    <img id="imagePreviewSrc" src="" class="img-fluid rounded" style="max-height:85vh;">
                    <div class="p-3">
                         <p id="imagePreviewCaption" class="small text-white-50 mb-0"></p>
                    </div>
                </div>
                 <div class="modal-footer border-0 p-2 justify-content-center">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ================== SCRIPT FOTO MODAL ================== -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const thumbs = document.querySelectorAll('.photo-thumb');
    const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
    const modalImg = document.getElementById('imagePreviewSrc');
    const modalCaption = document.getElementById('imagePreviewCaption');

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', function () {
            modalImg.src = this.dataset.image;
            modalCaption.textContent = this.dataset.caption || '';
            modal.show();
        });
    });

    document.getElementById('imagePreviewModal').addEventListener('hidden.bs.modal', function () {
        modalImg.src = '';
        modalCaption.textContent = '';
    });
});
</script>

<style>
/* Custom Tab Styles for Dark Theme */
.nav-tabs .nav-link {
    border: none;
    color: #a0a0a0;
    transition: all 0.3s ease;
}
.nav-tabs .nav-link:hover {
    color: var(--safety-orange);
    border-color: transparent;
    background: transparent;
}
.nav-tabs .nav-link.active {
    color: var(--safety-orange) !important;
    background-color: transparent !important;
    border-bottom: 2px solid var(--safety-orange) !important;
    font-weight: bold;
}
</style>
@endsection
