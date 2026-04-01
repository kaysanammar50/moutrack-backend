@extends('layouts.adventure')

@section('content')
<div class="container p-5">
    <div class="card glass-card p-4 mx-auto" style="max-width: 500px;">
        <h3 class="text-white mb-3">📸 Test Upload Foto Profil</h3>
        <p class="text-white-50 small mb-4">Gunakan tool ini untuk memastikan API upload berfungsi sebelum dicoba di Android.</p>

        <form id="uploadForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="text-white small fw-bold mb-2">Pilih Foto (Max 2MB)</label>
                <input type="file" name="photo" class="form-control bg-dark text-white border-secondary" accept="image/*" required>
            </div>
            
            <button type="submit" class="btn btn-emerald w-100 fw-bold">
                <i class="fas fa-upload me-2"></i> UPDATE PROFIL
            </button>
        </form>

        <div id="result" class="mt-3 d-none">
            <div class="alert alert-success border-success bg-opacity-25">
                <i class="fas fa-check-circle me-2"></i> <span id="msg"></span>
            </div>
            <div class="text-center mt-3">
                <p class="text-white-50 extra-small">Preview dari Server:</p>
                <img id="preview" src="" class="rounded-circle border border-emerald shadow" width="100" height="100">
            </div>
        </div>

        <div id="error" class="mt-3 d-none">
            <div class="alert alert-danger border-danger bg-opacity-25">
                <i class="fas fa-exclamation-circle me-2"></i> <span id="errMsg"></span>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Reset UI
    document.getElementById('result').classList.add('d-none');
    document.getElementById('error').classList.add('d-none');
    
    const formData = new FormData(this);
    // Tambahkan method spoofing jika perlu, tapi API kita pakai POST /api/profile/update biasanya
    // Cek route: Route::post('/api/profile/update', ...) -> Oh wait, API routes usually in api.php
    // Tapi kita tes lewat web session agar tidak perlu token bearer manual. 
    // Wait, ApiProfileController biasanya di api.php. User ini login web. 
    // Kita tembak route web kalau ada, atau kita perlu token.
    // Trik: Kita gunakan route web sementara atau API route dengan session cookie (Larave Sanctum supports SPA auth via cookie).
    
    // Mari coba post ke endpoint API langsung, karena local development biasanya cookie session kearah sana bisa jalan jika di config sanctum.
    // Jika gagal 401, kita buat route web khusus bridge.
    
    fetch('/api/profile/update', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
            // Jangan set Content-Type: multipart/form-data, biarkan browser set boundary
        },
        body: formData
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Upload gagal');
        return data;
    })
    .then(data => {
        document.getElementById('result').classList.remove('d-none');
        document.getElementById('msg').innerText = "Upload Berhasil!";
        // Update preview
        if(data.data && data.data.avatar) {
             document.getElementById('preview').src = data.data.avatar;
        }
    })
    .catch(err => {
        document.getElementById('error').classList.remove('d-none');
        document.getElementById('errMsg').innerText = err.message;
        console.error(err);
    });
});
</script>
@endsection
