<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoriteModel extends Model
{
    protected $table = 'favorites';
    protected $primaryKey = 'id_favorite';

    protected $fillable = [
        'id_user',
        'gunung_id',
        'status',
        'climb_date',
        'notes',
        'created_at',
        'updated_at'

    ];

    

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function gunung()
    {
        return $this->belongsTo(GunungModel::class, 'gunung_id');
    }
}
