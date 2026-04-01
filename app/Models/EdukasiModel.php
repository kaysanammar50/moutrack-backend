<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EdukasiModel extends Model
{
    use HasFactory;

    protected $table = 'edukasis'; // nama tabel

    // kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'gunung_id',
        'judul',
        'deskripsi',   // ubah dari 'konten' ke 'deskripsi'
        'kategori',    // tambahin biar sesuai tabel
        'sumber',
        'foto',
        'link_video',  // tambahin biar bisa isi link video juga
    ];

    // relasi ke GunungModel
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }
}
