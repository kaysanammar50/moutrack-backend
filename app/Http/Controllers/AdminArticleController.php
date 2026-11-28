<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ArticleRekomendasi;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    public function index()
    {
        $articles = ArticleRekomendasi::latest()->paginate(10);
        return view('admin.article.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.article.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'konten_html' => 'required|string',
            'meta_title' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        // Otomatis buat slug SEO unik dari judul artikel
        $baseSlug = Str::slug($request->judul);
        $slug = $baseSlug;
        $count = 1;
        while (ArticleRekomendasi::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $count;
            $count++;
        }

        ArticleRekomendasi::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'meta_title' => $request->meta_title ?? $request->judul,
            'meta_description' => $request->meta_description ?? $request->ringkasan,
            'meta_keywords' => $request->meta_keywords,
            'ringkasan' => $request->ringkasan,
            'konten_html' => $request->konten_html,
            'is_published' => true,
        ]);

        return redirect()->route('admin-article.index')->with('success', 'Artikel SEO & Slug otomatis berhasil diterbitkan!');
    }

    public function edit($id)
    {
        $article = ArticleRekomendasi::findOrFail($id);
        return view('admin.article.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = ArticleRekomendasi::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'ringkasan' => 'nullable|string',
            'konten_html' => 'required|string',
        ]);

        if ($article->judul !== $request->judul) {
            $baseSlug = Str::slug($request->judul);
            $slug = $baseSlug;
            $count = 1;
            while (ArticleRekomendasi::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            $article->slug = $slug;
        }

        $article->judul = $request->judul;
        $article->meta_title = $request->meta_title ?? $request->judul;
        $article->meta_description = $request->meta_description ?? $request->ringkasan;
        $article->meta_keywords = $request->meta_keywords;
        $article->ringkasan = $request->ringkasan;
        $article->konten_html = $request->konten_html;
        $article->save();

        return redirect()->route('admin-article.index')->with('success', 'Artikel SEO berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $article = ArticleRekomendasi::findOrFail($id);
        $article->delete();
        return back()->with('success', 'Artikel berhasil dihapus.');
    }
}
