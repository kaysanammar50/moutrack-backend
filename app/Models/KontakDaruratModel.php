<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontakDaruratModel extends Model
{
    use HasFactory;

    protected $table = 'kontak_darurat';

    protected $fillable = [
        'gunung_id',
        'nama_pos',
        'no_telp',
        'latitude',
        'longitude',
        'created_at',
        'updated_at'
    ];

    // Relasi ke Gunung
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }
}
