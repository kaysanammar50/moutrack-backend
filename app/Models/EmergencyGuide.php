<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyGuide extends Model
{
    use HasFactory;

    protected $table = 'emergency_guides';

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'foto',
        'audio_url',
    ];
}
