<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WaterSource extends Model
{
    use HasFactory;

    protected $table = 'water_sources';
    protected $fillable = [
        'gunung_id',
        'jalur_id',
        'user_id',
        'nama_lokasi',
        'latitude',
        'longitude',
        'status',
        'foto',
        'is_verified'
    ];

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }

    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function getPhotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
