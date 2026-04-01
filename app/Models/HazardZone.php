<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HazardZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'gunung_id',
        'name',
        'type',
        'latitude',
        'longitude',
        'radius_meter',
        'description',
        'is_active'
    ];

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }
}
