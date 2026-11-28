<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class KondisiModel extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'kondisi_gunung';

    // Kolom yang bisa diisi
    protected $fillable = [
        'gunung_id',
        'jalur_id',
        'status',
        'level',
        'suhu_celsius',
        'kecepatan_angin',
        'cuaca_icon',
        'cuaca_desc',
        'kondisi',
        'sumber',
    ];

    protected $casts = [
        'suhu_celsius' => 'float',
        'kecepatan_angin' => 'float',
    ];

    // Relasi ke tabel gunung
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    // Relasi ke tabel jalur
    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id');
    }
}
