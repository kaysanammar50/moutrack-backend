@extends('template-master')
section('title', 'Tambah Gunung')
@section('content')
<h2>Tambah Data Gunung</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form action="{{ url('/gunung/store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nama Gunung:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Lokasi:</label><br>
    <input type="text" name="lokasi" required><br><br>

    <label>Tinggi (m):</label><br>
    <input type="number" name="tinggi" required><br><br>

   o

    <label>Deskripsi:</label><br>
    <textarea name="deskripsi"></textarea><br><br>

    <label>Foto:</label><br>
    <input type="file" name="foto"><br><br>

    <button type="submit">Simpan</button>
</form>
@endsection
