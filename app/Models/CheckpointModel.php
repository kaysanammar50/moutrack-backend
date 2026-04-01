<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckpointModel extends Model
{
    use HasFactory;

    protected $table = 'checkpoints';

    protected $fillable = [
        'jalur_id',
        'nama_checkpoint',
        'latitude',
        'longitude',
        'altitude',
        'type',
        'description'
    ];

    public function jalur()
    {
        return $this->belongsTo(JalurModel::class, 'jalur_id');
    }
}
