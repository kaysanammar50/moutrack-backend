@extends('layouts.adventure')
@section('title', 'Tambah Foto')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="text-white mb-4">Upload Foto Baru</h3>

             @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/photos/store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung (Opsional)</label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary">
                                    <option value="" class="text-dark">-- Tidak ada / Pilih Gunung --</option>
                                    @foreach($gunungs as $g)
                                        <option value="{{ $g->id }}" class="text-dark">{{ $g->nama_gunung }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="jalur_id" class="form-label text-white">Pilih Jalur (Opsional)</label>
                                <select name="jalur_id" id="jalur_id" class="form-select bg-transparent text-white border-secondary">
                                    <option value="" class="text-dark">-- Tidak ada --</option>
                                    {{-- Jalur akan diisi otomatis lewat JS jika gunung dipilih --}}
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white">File Foto <span class="text-danger">*</span></label>
                            <input type="file" name="photo_path" class="form-control bg-transparent text-white border-secondary" accept="image/*" required>
                            <div class="form-text text-white-50">Format: JPG, PNG, JPEG. Maks 2MB.</div>
                        </div>

                        <div class="mb-5">
                            <label class="form-label text-white">Caption / Keterangan</label>
                            <textarea name="caption" class="form-control bg-transparent text-white border-secondary" rows="3" placeholder="Tulis keterangan foto..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/photos') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-lg px-5">
                                <i class="bi bi-cloud-upload me-2"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('gunung_id').addEventListener('change', function() {
        const gunungId = this.value;
        const jalurSelect = document.getElementById('jalur_id');
        
        // Reset jalur select
        jalurSelect.innerHTML = '<option value="" class="text-dark">-- Tidak ada --</option>';
        
        if (gunungId) {
            // Tampilkan loading state
            const loadingOption = document.createElement('option');
            loadingOption.text = 'Loading jalur...';
            loadingOption.className = 'text-dark';
            jalurSelect.add(loadingOption);
            
            // Ambil data jalur dari API
            fetch(`/api/gunung/${gunungId}/jalur`)
                .then(response => response.json())
                .then(data => {
                    // Hapus loading
                    jalurSelect.remove(1);
                    
                    if (data.success) {
                        data.data.forEach(jalur => {
                            const option = document.createElement('option');
                            option.value = jalur.id;
                            option.text = jalur.nama_jalur;
                            option.className = 'text-dark';
                            jalurSelect.add(option);
                        });
                    } else {
                        // Jika tidak ada jalur, biarkan kosong (hanya ada -- Tidak ada --)
                    }
                })
                .catch(error => {
                    console.error('Error fetching jalurs:', error);
                    jalurSelect.remove(1);
                    const errorOption = document.createElement('option');
                    errorOption.text = 'Gagal mengambil data';
                    errorOption.className = 'text-dark';
                    jalurSelect.add(errorOption);
                });
        }
    });

    // Jalankan sekali saat load jika sudah ada gunung yang terpilih
    if (document.getElementById('gunung_id').value) {
        document.getElementById('gunung_id').dispatchEvent(new Event('change'));
    }
</script>
@endsection
