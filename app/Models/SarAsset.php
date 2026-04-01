<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SarAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'gunung_id',
        'name',
        'type',
        'quantity',
        'status',
        'description'
    ];

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }
}
