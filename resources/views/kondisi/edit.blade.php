@extends('layouts.adventure')
@section('title', 'Edit Kondisi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="text-white">Edit Data Kondisi</h3>
                <a href="{{ url('/kondisi') }}" class="btn btn-secondary bg-transparent border-secondary text-white">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/kondisi/update/' . $kondisi->id) }}" method="POST">
                        @csrf
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Gunung --</option>
                                    @foreach($gunungs as $gunung)
                                        <option value="{{ $gunung->id }}" class="text-dark" {{ $kondisi->gunung_id == $gunung->id ? 'selected' : '' }}>
                                            {{ $gunung->nama_gunung }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="jalur_id" class="form-label text-white">Pilih Jalur <span class="text-danger">*</span></label>
                                <select name="jalur_id" id="jalur_id" class="form-select bg-transparent text-white border-secondary" required data-selected="{{ $kondisi->jalur_id }}">
                                    <option value="" class="text-dark">-- Pilih Jalur --</option>
                                    {{-- Akan diisi lewat JS --}}
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="kondisi" class="form-label text-white">Kondisi <span class="text-danger">*</span></label>
                            <textarea name="kondisi" id="kondisi" class="form-control bg-transparent text-white border-secondary" rows="4" required>{{ $kondisi->kondisi }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Sumber Informasi</label>
                            <input type="text" name="sumber" class="form-control bg-transparent text-white border-secondary h-50-px" value="{{ $kondisi->sumber }}">
                        </div>

                        <!-- INTEGRATED BROADCAST OPTION -->
                        <div class="mb-5 p-3 rounded border border-warning border-opacity-25" style="background: rgba(255, 193, 7, 0.05);">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="broadcastCheck" name="broadcast" value="1">
                                <label class="form-check-label text-white fw-bold cursor-pointer" for="broadcastCheck">
                                    <i class="fas fa-bullhorn text-warning me-2"></i> Siarkan Ulang Notifikasi?
                                </label>
                            </div>
                            <small class="text-white-50 ms-4 d-block mt-1">
                                Centang ini jika perubahan kondisi sangat penting (misal: Status Bahaya) dan perlu diketahui user secepatnya.
                            </small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-warning shadow-lg px-5 text-dark fw-bold">
                                <i class="bi bi-save me-2"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateJalurOptions(gunungId, selectedJalurId = null) {
        const jalurSelect = document.getElementById('jalur_id');
        
        // Kosongkan jalur lama
        jalurSelect.innerHTML = '<option value="" class="text-dark">-- Pilih Jalur --</option>';
        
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
                            if (selectedJalurId && jalur.id == selectedJalurId) {
                                option.selected = true;
                            }
                            jalurSelect.add(option);
                        });
                    } else {
                        const errorOption = document.createElement('option');
                        errorOption.text = 'Tidak ada jalur ditemukan';
                        errorOption.className = 'text-dark';
                        jalurSelect.add(errorOption);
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
    }

    document.getElementById('gunung_id').addEventListener('change', function() {
        updateJalurOptions(this.value);
    });

    // Jalankan saat load pertama kali
    window.addEventListener('load', function() {
        const gunungId = document.getElementById('gunung_id').value;
        const initialJalurId = document.getElementById('jalur_id').getAttribute('data-selected');
        if (gunungId) {
            updateJalurOptions(gunungId, initialJalurId);
        }
    });
</script>
@endsection