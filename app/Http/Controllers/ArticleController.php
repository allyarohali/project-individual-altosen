<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Halaman daftar artikel
     */
    public function index()
    {
        $articles = Article::latest()->get();

        return view(
            'articles.index',
            compact('articles')
        );
    }

    /**
     * Detail artikel
     */
    public function show($slug)
    {
        $article = Article::where(
            'slug',
            $slug
        )->firstOrFail();

        return view(
            'articles.detail',
            compact('article')
        );
    }
}
