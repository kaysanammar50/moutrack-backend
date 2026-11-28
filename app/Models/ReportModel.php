<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportModel extends Model
{
    use HasFactory;

    protected $table = 'laporan_user';
    protected $guarded = ['id'];
    protected $appends = ['photo_url'];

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

    public function getPhotoUrlAttribute()
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }
}
