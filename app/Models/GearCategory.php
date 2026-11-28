<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GearCategory extends Model
{
    use HasFactory;

    protected $table = 'gear_categories';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'icon',
        'deskripsi',
    ];

    public function gearItems()
    {
        return $this->hasMany(GearItem::class, 'kategori_id');
    }
}
