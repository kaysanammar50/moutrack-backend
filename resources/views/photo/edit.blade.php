@extends('layouts.adventure')
@section('title', 'Edit Aturan')

@section('content')
<div class="container">
    <h2>Edit Data Aturan</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ url('/aturan/update/' . $aturans->id) }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="gunung_id" class="form-label">Pilih Gunung</label>
        <select name="gunung_id" id="gunung_id" class="form-select" required>
            <option value="">-- Pilih Gunung --</option>
            @foreach($gunungs as $gunung)
                <option value="{{ $gunung->id }}" {{ $aturans->gunung_id == $gunung->id ? 'selected' : '' }}>
                    {{ $gunung->nama_gunung }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="aturan" class="form-label">Aturan</label>
        <textarea name="aturan" id="aturanae" class="form-control" rows="4" required>{{ $aturans->aturan }}</textarea>
    </div>

    <div class="mb-3">
        <label for="persyaratan" class="form-label">Persyaratan</label>
        <textarea name="persyaratan" id="persyaratan" class="form-control" rows="3">{{ $aturans->persyaratan }}</textarea>
    </div>

    <div class="mb-3">
        <label for="biaya" class="form-label">Biaya (Rp)</label>
        <input type="number" name="biaya" id="biaya" class="form-control" value="{{ $aturans->biaya }}">
    </div>

    <div class="d-flex justify-content-between">
        <a href="{{ url('/aturan') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
</div>
@endsection