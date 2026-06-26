<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Menampilkan daftar semua artikel (publik)
     */
    public function index(Request $request)
    {
        $query = Article::where('is_active', true);

        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        if ($sort == 'latest') {
            $query->orderByDesc('published_at');
        } elseif ($sort == 'oldest') {
            $query->orderBy('published_at');
        } elseif ($sort == 'popular') {
            $query->orderByDesc('views');
        } elseif ($sort == 'title_asc') {
            $query->orderBy('title');
        } elseif ($sort == 'title_desc') {
            $query->orderByDesc('title');
        }

        $articles = $query->paginate(9)->withQueryString();

        // Artikel unggulan (terbaru)
        $featuredArticle = Article::where('is_active', true)
            ->orderByDesc('published_at')
            ->first();

        // Daftar kategori unik
        $categories = Article::where('is_active', true)
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('articles.index', compact('articles', 'featuredArticle', 'categories'));
    }

    /**
     * Menampilkan detail artikel (publik)
     */
    public function show($slug)
    {
        $article = Article::where('slug', $slug)
            ->orWhere('id', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Increment views
        $article->increment('views');

        // Artikel terkait
        $relatedArticles = Article::where('is_active', true)
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
