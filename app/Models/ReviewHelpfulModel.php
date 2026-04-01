<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewHelpfulModel extends Model
{
    protected $table = 'review_helpful';
    
    protected $fillable = [
        'review_id',
        'user_id',
    ];

    public $timestamps = false;
    protected $dates = ['created_at'];

    public function review()
    {
        return $this->belongsTo(ReviewModel::class, 'review_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }
}