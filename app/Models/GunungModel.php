<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GunungModel extends Model
{
    use HasFactory;

    protected $table = 'gunungs';
    protected $appends = ['foto_url'];

    protected $fillable = [
        'nama_gunung',
        'terrain_type',      // Jenis medan: mountain, hill, forest, general (Untuk Universal Tracking)
        'difficulty_level',   // Level: easy, medium, hard, extreme (Analisis resiko otomatis)
        'tinggi_mdpl',
        'lokasi',
        'deskripsi',
        'foto',
        'rating_avg',
        'total_reviews',
        'status', // Added status
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'tinggi_mdpl' => 'integer',
        'rating_avg' => 'double',
        'total_reviews' => 'integer',
        'latitude' => 'double',
        'longitude' => 'double',
    ];

    // Accessor untuk URL foto lengkap
    public function getFotoUrlAttribute()
    {
        if (!$this->foto) return null;

        // Jika sudah berupa URL lengkap (HTTP/HTTPS), kembalikan langsung
        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        return url('storage/' . $this->foto);
    }

    // Relasi ke jalur
    public function jalurs()
    {
        return $this->hasMany(JalurModel::class, 'gunung_id');
    }

    // Relasi ke guide
    public function guides()
    {
        return $this->hasMany(GuidesModel::class, 'gunung_id');
    }

    // Relasi ke aturan
    public function aturans()
    {
        return $this->hasMany(AturanModel::class, 'gunung_id');
    }

    // Relasi ke kondisi
    public function kondisis()
    {
        return $this->hasMany(KondisiModel::class, 'gunung_id');
    }

    // Relasi ke edukasi
    public function edukasis()
    {
        return $this->hasMany(EdukasiModel::class, 'gunung_id');
    }

    // Relasi ke photos
    public function photos()
    {
        return $this->hasMany(PhotoModel::class, 'gunung_id');
    }

    // Relasi ke reviews
    public function reviews()
    {
        return $this->hasMany(ReviewModel::class, 'gunung_id')->orderBy('created_at', 'desc');
    }

    // Relasi ke favorites
    public function favorites()
    {
        return $this->hasMany(FavoriteModel::class, 'gunung_id');
    }

    /**
     * Relasi ke Peralatan (Gears)
     */
    public function gears()
    {
        return $this->belongsToMany(Gear::class, 'gunung_gear', 'gunung_id', 'gear_id')
                    ->withPivot('status', 'catatan_khusus', 'trip_type', 'min_quantity', 'unit', 'is_per_day')
                    ->withTimestamps();
    }

    // Check apakah gunung ini difavoritkan oleh user tertentu
    public function isFavoritedBy($userId)
    {
        return $this->favorites()->where('id_user', $userId)->exists();
    }

}
