<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GunungGear extends Model
{
    use HasFactory;

    protected $table = 'gunung_gear';
    protected $fillable = [
        'gunung_id',
        'gear_id',
        'status',
        'catatan_khusus',
        'trip_type',
        'min_quantity',
        'unit',
        'is_per_day'
    ];

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }

    public function gear()
    {
        return $this->belongsTo(Gear::class, 'gear_id', 'id');
    }
}
