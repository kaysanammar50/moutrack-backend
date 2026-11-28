<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SosAlert extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'latitude',
        'longitude',
        'altitude',
        'gunung_id',
        'jalur_id',
        'message',
        'status',
        'handled_by',
        'handler_notes',
        'acknowledged_at',
        'resolved_at',
        'battery_level',
        'network_type',
        'is_offline_queued',
        'audio_note',
        'priority_score',
        'incident_type',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'acknowledged_at' => 'datetime',
        'resolved_at' => 'datetime',
        'is_offline_queued' => 'boolean',
    ];

    // ==========================================
    // RELATIONSHIPS - DIPERBAIKI! ✅
    // ==========================================

    /**
     * Pendaki yang mengirim SOS
     * FK: user_id (int) → PK: users.id_user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    /**
     * Gunung tempat kejadian
     */
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }

    /**
     * Jalur yang sedang didaki
     */
    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id', 'id');
    }

    /**
     * SAR yang menangani
     * FK: handled_by (int) → PK: users.id_user
     */
    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by', 'id_user');
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['resolved', 'false_alarm']);
    }

    public function scopeForGunung($query, $gunungId)
    {
        return $query->where('gunung_id', $gunungId);
    }

    // ==========================================
    // HELPERS
    // ==========================================

    public function isUrgent()
    {
        return $this->status === 'pending' && 
               $this->created_at->diffInMinutes(now()) > 5;
    }

    public function getStatusColor()
    {
        return match($this->status) {
            'pending' => 'red',
            'acknowledged' => 'yellow',
            'responding' => 'blue',
            'resolved' => 'green',
            'false_alarm' => 'gray',
            default => 'gray'
        };
    }

    public function getStatusLabel()
    {
        return match($this->status) {
            'pending' => 'Menunggu Respon',
            'acknowledged' => 'Dilihat SAR',
            'responding' => 'Tim Sedang Menuju',
            'resolved' => 'Selesai',
            'false_alarm' => 'Alarm Palsu',
            default => $this->status
        };
    }
}