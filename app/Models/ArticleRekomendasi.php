<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleRekomendasi extends Model
{
    use HasFactory;

    protected $table = 'article_rekomendasi';

    protected $fillable = [
        'judul',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'thumbnail',
        'ringkasan',
        'konten_html',
        'views_count',
        'is_published',
    ];
}
