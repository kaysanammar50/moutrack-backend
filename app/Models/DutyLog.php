<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DutyLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'gunung_id',
        'shift_type',
        'notes',
        'handover_to_user_id',
        'weather_status',
        'hiker_count_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    public function handoverTo()
    {
        return $this->belongsTo(User::class, 'handover_to_user_id', 'id_user');
    }
}
