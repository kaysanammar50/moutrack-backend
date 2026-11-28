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
        'notes',
        'group_size',
        'emergency_contact',
        'equipment_list',    // JSON list of gear items from Android app
        'equipment_status',  // pending | verified | rejected (officer verification)
    ];

    protected $casts = [
        'check_in_at' => 'datetime',
        'check_out_at' => 'datetime',
        'expected_return_at' => 'datetime',
        'equipment_list' => 'array', // Auto-decode JSON to PHP array
    ];

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['completed']);
    }

    /**
     * Scope: manifest yang masih aktif (belum selesai/completed).
     * Gunakan ini di controller untuk konsistensi.
     */
    public function scopeActiveStatus($query)
    {
        return $query->whereIn('status', ['booked', 'hiking', 'overdue']);
    }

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
