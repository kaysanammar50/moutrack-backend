<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoComment extends Model
{
    protected $table = 'photo_comments';

    protected $fillable = [
        'photo_id',
        'user_id',
        'comment'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function photo()
    {
        return $this->belongsTo(PhotoModel::class, 'photo_id');
    }
}
