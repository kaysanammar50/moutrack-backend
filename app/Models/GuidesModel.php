<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GuidesModel extends Model
{
    use HasFactory;
      protected $table = 'guides'; // nama tabel

    // kolom yang bisa diisi
      protected $fillable = [
        'gunung_id',
        'nama_guide',
        'kontak',
        'bahasa_dikuasai',
        'pengalaman',
        'rating',
        
    ];

    // relasi: 1 jalur milik 1 gunung
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }
}


