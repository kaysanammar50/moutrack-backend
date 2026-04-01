@extends('layouts.adventure')
@section('title', 'Tambah Kondisi')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <h3 class="text-white mb-4">Tambah Data Kondisi Gunung</h3>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 glass-card">
                <div class="card-body p-5">
                    <form action="{{ url('/kondisi/store') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="gunung_id" class="form-label text-white">Pilih Gunung <span class="text-danger">*</span></label>
                                <select name="gunung_id" id="gunung_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Gunung --</option>
                                    @foreach($gunungs as $gunung)
                                        <option value="{{ $gunung->id }}" class="text-dark">{{ $gunung->nama_gunung }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="jalur_id" class="form-label text-white">Pilih Jalur <span class="text-danger">*</span></label>
                                <select name="jalur_id" id="jalur_id" class="form-select bg-transparent text-white border-secondary" required>
                                    <option value="" class="text-dark">-- Pilih Jalur --</option>
                                    {{-- Jalur akan diisi otomatis lewat JS --}}
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="kondisi" class="form-label text-white">Kondisi Saat Ini <span class="text-danger">*</span></label>
                            <textarea name="kondisi" id="kondisi" class="form-control bg-transparent text-white border-secondary" rows="4" placeholder="Deskripsikan kondisi jalur pendakian..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-50 text-uppercase small ls-1 fw-bold">Sumber Informasi</label>
                            <input type="text" name="sumber" class="form-control bg-transparent text-white border-secondary h-50-px" placeholder="Contoh: Petugas Pos 2 / Laporan Warga">
                        </div>

                        <!-- INTEGRATED BROADCAST OPTION -->
                        <div class="mb-5 p-3 rounded border border-warning border-opacity-25" style="background: rgba(255, 193, 7, 0.05);">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="broadcastCheck" name="broadcast" value="1">
                                <label class="form-check-label text-white fw-bold cursor-pointer" for="broadcastCheck">
                                    <i class="fas fa-bullhorn text-warning me-2"></i> Kirim Notifikasi Broadcast?
                                </label>
                            </div>
                            <small class="text-white-50 ms-4 d-block mt-1">
                                Jika dicentang, update ini akan langsung dikirim ke notifikasi HP seluruh user sebagai peringatan.
                            </small>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url('/kondisi') }}" class="btn btn-secondary bg-transparent border-secondary text-white">Batal</a>
                            <button type="submit" class="btn btn-primary shadow-lg px-5">
                                <i class="bi bi-save me-2"></i> Simpan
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
    });

    // Jalankan sekali saat load jika sudah ada gunung yang terpilih (untuk case edit nanti)
    if (document.getElementById('gunung_id').value) {
        document.getElementById('gunung_id').dispatchEvent(new Event('change'));
    }
</script>
@endsection
