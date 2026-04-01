<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAchievement extends Model
{
    protected $table = 'user_achievements';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'achievement_type',
        'title',
        'description',
        'earned',
        'earned_at'
    ];

    protected $casts = [
        'earned' => 'boolean',
        'earned_at' => 'datetime'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}