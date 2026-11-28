@extends('layouts.adventure')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-white">Detail Jalur</h3>
        <a href="{{ url('/jalur') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    
                    <div class="row">
                        <div class="col-md-8">
                             <h2 class="text-safety-orange mb-3">{{ $jalur->nama_jalur }}</h2>
                             
                             <div class="row mb-3">
                                 <div class="col-sm-4 text-secondary">Lokasi Gunung</div>
                                 <div class="col-sm-8 text-white fw-bold">{{ optional($jalur->gunung)->nama_gunung ?? '-' }}</div>
                             </div>

                             <div class="row mb-3">
                                 <div class="col-sm-4 text-secondary">Estimasi Waktu</div>
                                 <div class="col-sm-8 text-white">{{ $jalur->estimasi_waktu }}</div>
                             </div>

                             <div class="row mb-3">
                                 <div class="col-sm-4 text-secondary">Tingkat Kesulitan</div>
                                 <div class="col-sm-8">
                                     @php
                                        $difficulty = strtolower($jalur->tingkat_kesulitan);
                                        $badge = $difficulty == 'mudah' ? 'bg-success' :
                                                 ($difficulty == 'sedang' ? 'bg-warning text-dark' : 'bg-danger');
                                    @endphp
                                    <span class="badge {{ $badge }} px-3 py-2">{{ ucfirst($jalur->tingkat_kesulitan) }}</span>
                                 </div>
                             </div>

                             <div class="mt-4">
                                 <h5 class="text-white mb-2">Deskripsi</h5>
                                 <div class="text-white opacity-75" style="line-height: 1.8;">
                                     {!! $jalur->deskripsi ?? '<em class="text-white-50">Belum ada deskripsi.</em>' !!}
                                 </div>
                             </div>
                        </div>

                        <div class="col-md-4">
                            <h5 class="text-white mb-3">Peta Visual</h5>
                             @if($jalur->foto_peta)
                                <img src="{{ asset('storage/'.$jalur->foto_peta) }}" alt="Foto Peta" class="img-fluid rounded border border-secondary shadow-lg cursor-pointer photo-thumb" 
                                data-bs-toggle="modal"
                                data-bs-target="#imagePreviewModal"
                                data-image="{{ asset('storage/'.$jalur->foto_peta) }}"
                                style="max-height: 250px; width: 100%; object-fit: cover;">
                                <p class="text-center text-muted small mt-2">Klik untuk memperbesar</p>
                            @else
                                <div class="bg-dark rounded d-flex align-items-center justify-content-center text-secondary border border-secondary" style="height: 150px;">
                                    <i class="fas fa-map fa-3x"></i>
                                    <span class="ms-2">Tidak ada peta</span>
                                </div>
                            @endif

                            <div class="mt-4 pt-3 border-top border-secondary">
                                <h5 class="text-white mb-3">Manajemen Peta Digital</h5>
                                
                                <div class="mb-3">
                                    <label class="text-secondary d-block mb-1" style="font-size: 0.8rem;">Status GeoJSON (Rute)</label>
                                    @if($jalur->path_json)
                                        <div class="alert alert-success py-2 px-3 border-0 d-flex align-items-center mb-0" style="background: rgba(25, 135, 84, 0.2);">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small class="text-white fw-bold">Data Jalur Tersedia</small>
                                        </div>
                                    @else
                                        <div class="alert alert-secondary py-2 px-3 border-0 d-flex align-items-center mb-0" style="background: rgba(108, 117, 125, 0.2);">
                                            <i class="fas fa-times-circle text-secondary me-2"></i>
                                            <small class="text-white-50 fw-bold">Rute Belum Diupload</small>
                                        </div>
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <label class="text-secondary d-block mb-1" style="font-size: 0.8rem;">Titik Koordinat (Checkpoints)</label>
                                    <div class="text-white fw-bold mb-2">
                                        <i class="fas fa-map-pin text-safety-orange me-1"></i> {{ $jalur->checkpoints->count() }} Titik Terdaftar
                                    </div>
                                    <a href="{{ url('/jalur/checkpoints/' . $jalur->id) }}" class="btn btn-primary w-100 fw-bold shadow-sm py-2">
                                        <i class="fas fa-edit me-1"></i> Kelola Checkpoints
                                    </a>
                                </div>
                                
                                <a href="{{ url('/jalur/edit/' . $jalur->id) }}" class="btn btn-outline-warning w-100 fw-bold py-2">
                                    <i class="fas fa-file-upload me-1"></i> Upload/Update GeoJSON
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================== MODAL PREVIEW PETA ================== -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-secondary text-white">
            <div class="modal-body text-center p-0">
                <img id="imagePreviewSrc" src="" class="img-fluid rounded" style="max-height:85vh;">
            </div>
             <div class="modal-footer border-0 p-2 justify-content-center">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('imagePreviewModal');
    const modalImg = document.getElementById('imagePreviewSrc');

    modal.addEventListener('show.bs.modal', function (event) {
        const trigger = event.relatedTarget;
        const imageUrl = trigger.getAttribute('data-image');
        modalImg.src = imageUrl;
    });

    modal.addEventListener('hidden.bs.modal', function () {
        modalImg.src = '';
    });
});
</script>
@endsection
