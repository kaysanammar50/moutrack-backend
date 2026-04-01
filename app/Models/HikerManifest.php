<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HikerManifest extends Model
{
    use HasFactory;

    protected $table = 'hiker_manifests';

    protected $fillable = [
        'user_id',
        'gunung_id',
        'jalur_id',
        'booking_code',
        'check_in_at',
        'check_out_at',
        'expected_return_at',
        'status',
        'notes'
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'expected_return_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id');
    }
}
