<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoModel extends Model
{
    protected $table = 'photos';
    protected $primaryKey = 'id_photo';
    
    protected $fillable = [
        'user_id',
        'gunung_id',
        'jalur_id',
        'photo_path',
        'caption',
        'status',
    ];

    protected $appends = ['photo_url'];

    // --- RELASI SOSIAL ---
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function likes()
    {
        return $this->hasMany(PhotoLike::class, 'photo_id');
    }

    public function comments()
    {
        return $this->hasMany(PhotoComment::class, 'photo_id');
    }

    // Accessor untuk URL foto lengkap
    public function getPhotoUrlAttribute()
    {
        if (!$this->photo_path) return null;

        // Jika sudah berupa URL lengkap (HTTP/HTTPS), kembalikan langsung
        if (str_starts_with($this->photo_path, 'http://') || str_starts_with($this->photo_path, 'https://')) {
            return $this->photo_path;
        }
        
        // Handle legacy paths that were stored as 'images/photos/...'
        if (str_starts_with($this->photo_path, 'images/')) {
            return asset($this->photo_path);
        }

        return asset('storage/' . $this->photo_path);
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