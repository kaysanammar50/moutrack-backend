<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClimbingHistoryModel extends Model
{
    use HasFactory;

    protected $table = 'climbing_history';

    protected $fillable = [
        'user_id',
        'gunung_id',
        'tanggal_pendakian',
        'status', // success, failed
        'catatan',
        'foto_bukti',
        'total_distance_km',
        'elevation_gain_m',
        'max_altitude_m',
        'duration_minutes'
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke Gunung
     */
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    /**
     * Accessor untuk URL foto bukti
     */
    public function getFotoBuktiUrlAttribute()
    {
        return $this->foto_bukti ? url('storage/' . $this->foto_bukti) : null;
    }
}
