<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AturanModel extends Model
{
    use HasFactory;
    protected $table = 'aturan_gunung'; // nama tabel
    protected $fillable = [
        'gunung_id',
        'aturan',
        'persyaratan',
        'biaya',
        'created_at',
        'updated_at'
    ];
      // relasi ke GunungModel
    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id', 'id');
    }
}



  

