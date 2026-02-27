<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Affiche la liste des articles pour le blog (Frontend)
     */
    public function index(Request $request)
    {
        $query = Article::with(['author', 'category'])
            ->where('is_published', true)
            ->latest();

        // Filtrage par catégorie via l'URL (?category=humanitaire)
        if ($request->has('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        return view('articles.index', [
            'articles' => $query->paginate(12),
            'categories' => Category::has('articles')->get(),
            // On récupère l'article "A la une" pour le header du blog
            'featuredArticle' => Article::where('is_featured', true)->first()
        ]);
    }

    /**
     * Affiche un article détaillé
     */
    public function show($slug)
    {
        $article = Article::with(['author', 'category'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // On incrémente les statistiques de lecture
        $article->increment('views');

        // Articles suggérés (même catégorie, sauf l'actuel)
        $related = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->where('is_published', true)
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'related'));
    }
}
