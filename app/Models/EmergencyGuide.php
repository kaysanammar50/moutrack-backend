<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmergencyGuide extends Model
{
    use HasFactory;

    protected $table = 'emergency_guides';
    protected $appends = ['foto_url', 'audio_full_url'];

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'foto',
        'audio_url',
    ];

    public function getFotoUrlAttribute()
    {
        if (!$this->foto) return null;
        if (str_starts_with($this->foto, 'http')) return $this->foto;
        return asset('storage/' . $this->foto);
    }

    public function getAudioFullUrlAttribute()
    {
        if (!$this->audio_url) return null;
        if (str_starts_with($this->audio_url, 'http')) return $this->audio_url;
        return asset('storage/' . $this->audio_url);
    }
}
