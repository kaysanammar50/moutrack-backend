<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GearCategory;
use App\Models\GearItem;
use App\Models\ArticleRekomendasi;

class RekomendasiController extends Controller
{
    /**
     * Halaman Utama Rekomendasi Gear (Katalog & Artikel Terbaru)
     */
    public function index(Request $request)
    {
        $categories = GearCategory::withCount('gearItems')->get();
        $articles = ArticleRekomendasi::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->paginate(6);
        
        $featuredGears = GearItem::with('category')
            ->where('is_active', true)
            ->orderBy('rating', 'desc')
            ->take(6)
            ->get();

        return view('user-portal.rekomendasi-index', compact('categories', 'articles', 'featuredGears'));
    }

    /**
     * Halaman Detail Artikel Rekomendasi (SEO Engine Page)
     */
    public function showArticle($slug)
    {
        $article = ArticleRekomendasi::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment view count
        $article->increment('views_count');

        $relatedGears = GearItem::where('is_active', true)
            ->orderBy('rating', 'desc')
            ->take(4)
            ->get();

        $recentArticles = ArticleRekomendasi::where('id', '!=', $article->id)
            ->where('is_published', true)
            ->take(3)
            ->get();

        return view('user-portal.rekomendasi-detail', compact('article', 'relatedGears', 'recentArticles'));
    }

    /**
     * Halaman Filter Berdasarkan Kategori Gear
     */
    public function byCategory($slug)
    {
        $category = GearCategory::where('slug', $slug)->firstOrFail();
        $gears = GearItem::where('kategori_id', $category->id)
            ->where('is_active', true)
            ->paginate(9);

        $categories = GearCategory::all();

        return view('user-portal.rekomendasi-category', compact('category', 'gears', 'categories'));
    }
}
