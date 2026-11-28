<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // PENTING untuk API authentication

class User extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';

    // Role Constants
    const ROLE_ADMIN = 'admin';
    const ROLE_USER = 'user';
    const ROLE_SAR = 'sar';
    const ROLE_OFFICER = 'officer';

    protected $appends = ['avatar_url'];



    /**
     * PENJELASAN $fillable:
     * Ini adalah field yang boleh diisi secara mass assignment
     * (create, update)
     */
    protected $fillable = [
        'username',
        'password',
        'name',
        'email',
        'avatar',
        // 🛡️ 'role' DIHAPUS dari fillable untuk mencegah mass assignment attack
        // Set role secara eksplisit di controller: $user->role = 'user';
        'active',
        'member_since',
        'hiking_level',
        'total_reviews',
        'gunung_id',
        'fcm_token',
        'gender',
        'address',
        'profile_photo_path',
        'phone_number',
        'emergency_contact',
    ];

    /**
     * PENJELASAN $hidden:
     * Field ini tidak akan dimunculkan saat user di-convert ke JSON
     * Biar password ngak keliatan di response API
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * PENJELASAN $casts:
     * Otomatis convert tipe data field saat diambil dari database
     */
    protected $casts = [
        'active' => 'boolean',
        'member_since' => 'date'
    ];

    // ==========================================
    // RELASI KE TABEL LAIN
    // ==========================================

    public function favorites()
    {
        return $this->hasMany(FavoriteModel::class, 'id_user', 'id_user');
    }

    public function reviews()
    {
        return $this->hasMany(ReviewModel::class, 'user_id', 'id_user');
    }

    public function photos()
    {
        return $this->hasMany(PhotoModel::class, 'user_id', 'id_user');
    }

    public function climbingHistories()
    {
        return $this->hasMany(ClimbingHistoryModel::class, 'user_id', 'id_user');
    }

    public function manifests()
    {
        return $this->hasMany(HikerManifest::class, 'user_id', 'id_user');
    }

    public function currentManifest()
    {
        return $this->hasOne(HikerManifest::class, 'user_id', 'id_user')
            ->whereIn('status', ['hiking', 'overdue'])
            ->latest();
    }

    // public function activities()
    // {
    //     return $this->hasMany(UserActivity::class, 'user_id', 'id_user');
    // }

    public function achievements()
    {
        return $this->hasMany(UserAchievement::class, 'user_id', 'id_user');
    }

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }

    // ✅ NEW: Relations for leaderboard scoring
    public function waterSources()
    {
        return $this->hasMany(\App\Models\WaterSource::class, 'user_id', 'id_user');
    }

    public function trailReports()
    {
        return $this->hasMany(ReportModel::class, 'user_id', 'id_user');
    }

    // ==========================================
    // COMPUTED ATTRIBUTES (Hitung otomatis)
    // ==========================================

    /**
     * Hitung berapa gunung yang sudah didaki user (berdasarkan status completed di favorit)
     */
    public function getMountainsClimbedAttribute()
    {
        return $this->favorites()->where('status', 'completed')->count();
    }

    /**
     * Hitung total review yang ditulis user
     */
    public function getTotalReviewsAttribute()
    {
        return $this->reviews()->count();
    }

    /**
     * Hitung total helpful votes dari semua review user
     */
    public function getHelpfulVotesAttribute()
    {
        // Asumsi ada field helpful_count di tabel reviews
        return $this->reviews()->sum('helpful_count');
    }

    /**
     * PENJELASAN:
     * Accessor untuk format nama yang lebih rapi
     * Kalau name kosong, return username
     */
    public function getDisplayNameAttribute()
    {
        return $this->name ?? $this->username;
    }

    /**
     * Check apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check apakah user adalah petugas resmi (Officer/Ranger)
     */
    public function isOfficer()
    {
        return $this->role === self::ROLE_OFFICER;
    }

    /**
     * Check apakah user adalah tim SAR
     */
    public function isSar()
    {
        return $this->role === self::ROLE_SAR;
    }

    /**
     * Check apakah akun aktif
     */
    public function isActive()
    {
        return $this->active == 1;
    }

    /**
     * Accessor untuk URL avatar lengkap
     */
    public function getAvatarUrlAttribute()
    {
        if (!$this->avatar) {
            // Default UI-Avatars if no avatar set
            return "https://ui-avatars.com/api/?name=" . urlencode($this->name ?? $this->username) . "&background=random";
        }

        // Jika sudah berupa URL lengkap (HTTP/HTTPS), kembalikan langsung
        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        return url('storage/' . $this->avatar);
    }
}
