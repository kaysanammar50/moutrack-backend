<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';
    
    protected $fillable = [
        'user_id',
        'gunung_id',
        'jalur_id',
        'rating',
        'judul',
        'review',
        'foto',
        'tanggal_pendakian',
        'helpful_count',
    ];

    protected $casts = [
        'rating' => 'integer',
        'helpful_count' => 'integer',
        'tanggal_pendakian' => 'date',
    ];

    // Accessor untuk URL foto
    public function getFotoUrlAttribute()
    {
        return $this->foto ? url('storage/' . $this->foto) : null;
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    // Relasi ke gunung
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    // Relasi ke jalur
    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id');
    }

    // Relasi ke helpful
    public function helpfuls()
    {
        return $this->hasMany(ReviewHelpfulModel::class, 'review_id');
    }

    // Check apakah user sudah klik helpful
    public function isHelpfulBy($userId)
    {
        return $this->helpfuls()->where('user_id', $userId)->exists();
    }
}