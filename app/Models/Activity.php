<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Activity extends Model
{
    use HasFactory;

    // Nama tabel (kalau kamu tidak pakai konvensi jamak otomatis)
    protected $table = 'activities';

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'user_id',
        'action',
        'description',
        'related_table',
        'related_id',
    ];

    // Relasi ke model User (biar tahu siapa yang melakukan aksi)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    // Akses deskripsi yang sudah diformat (misal untuk tampil di dashboard)
    public function getFormattedDescriptionAttribute()
    {
        return ucfirst($this->description);
    }

    // Waktu relatif (misalnya: "2 jam lalu")
    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
