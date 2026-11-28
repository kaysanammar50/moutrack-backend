<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SafetyAuditLog extends Model
{
    use HasFactory;

    protected $table = 'safety_audit_logs';

    protected $fillable = [
        'user_id',
        'type',
        'priority',
        'tag',
        'message',
        'details',
        'latitude',
        'longitude',
        'device_info',
        'app_version'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}
