<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gear extends Model
{
    use HasFactory;

    protected $table = 'gears';
    protected $fillable = [
        'nama_gear',
        'kategori',
        'deskripsi',
        'icon_url'
    ];

    public function gunungs()
    {
        return $this->belongsToMany(GunungModel::class, 'gunung_gear', 'gear_id', 'gunung_id')
                    ->withPivot('status', 'catatan_khusus', 'trip_type', 'min_quantity', 'unit', 'is_per_day')
                    ->withTimestamps();
    }
}
