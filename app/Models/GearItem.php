<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GearItem extends Model
{
    use HasFactory;

    protected $table = 'gear_items';

    protected $fillable = [
        'kategori_id',
        'nama_produk',
        'brand',
        'slug',
        'harga_estimasi',
        'foto_produk',
        'foto_galeri',
        'rating',
        'review_singkat',
        'kelebihan',
        'kekurangan',
        'link_tokopedia',
        'link_shopee',
        'link_tiktok',
        'link_official',
        'badge',
        'is_active',
    ];

    protected $casts = [
        'foto_galeri' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(GearCategory::class, 'kategori_id');
    }
}
