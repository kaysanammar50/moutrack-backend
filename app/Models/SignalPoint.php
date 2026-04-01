<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignalPoint extends Model
{
    use HasFactory;
    protected $table = 'signal_points';
    protected $fillable = [
        'user_id',
        'gunung_id',
        'jalur_id',
        'latitude',
        'longitude',
        'altitude',
        'accuracy',
        'status',
        'battery_level',
        'provider',
        'signal_strength'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }

    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id', 'id');
    }
}
