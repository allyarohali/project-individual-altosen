<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ProjectsController extends Controller
{
    public function index()
    {
        $projects = Article::latest()->get();

        return view('projects.index', compact('projects'));
    }

    public function show($slug)
    {
        $project = Article::where('slug', $slug)
            ->firstOrFail();

        return view('projects.detail', compact('project'));
    }
}
