<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotifikasiModel extends Model
{


    use HasFactory;
    protected $table = 'notifikasi'; // Nama tabel di database
    protected $fillable = ['user_id', 'judul', 'isi', 'type', 'gunung_id', 'dibaca', 'read_count', 'created_at', 'updated_at']; // Kolom yang bisa diisi

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}
