<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JalurModel extends Model
{
    use HasFactory;
     protected $table = 'jalurs'; // nama tabel

    // kolom yang bisa diisi
      protected $fillable = [
        'gunung_id',
        'nama_jalur',
        'deskripsi',
        'estimasi_waktu',
        'tingkat_kesulitan',
        'foto_peta',
        'path_json',
    ];

    public function checkpoints()
    {
        return $this->hasMany(CheckpointModel::class, 'jalur_id');
    }

    // relasi: 1 jalur milik 1 gunung
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class);
    }
        public function kondisis()
    {
        return $this->hasMany(KondisiModel::class, 'jalur_id');
    }
    public function photos()
{
    return $this->hasMany(PhotoModel::class, 'jalur_id');
}

}

