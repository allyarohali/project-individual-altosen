<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ArticleController extends Controller
{
    /**
     * Menampilkan semua artikel
     */
    public function index(Request $request)
    {
        $query = Article::query();

        if ($request->search) {

            $query->where(
                'title',
                'like',
                '%' . $request->search . '%'
            );

        }

        $articles = $query
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view(
            'admin.articles.index',
            compact('articles')
        );
    }


    /**
     * Menampilkan form tambah artikel
     */
    public function create()
    {
        return view('admin.articles.create');
    }

    /**
     * Menyimpan artikel baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')
                ->store('articles', 'public');
        }

        Article::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'thumbnail' => $thumbnail,
            'content' => $request->content,
        ]);

        return redirect('/admin/articles')
            ->with('success', 'Artikel berhasil ditambahkan');
    }

    /**
     * Detail artikel (opsional)
     */
    public function show(string $id)
    {
        $article = Article::findOrFail($id);

        return view('admin.articles.show', compact('article'));
    }

    /**
     * Form edit artikel
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        return view('admin.articles.edit', compact('article'));
    }

    /**
     * Update artikel
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->content,
        ];

        if ($request->hasFile('thumbnail')) {

            $data['thumbnail'] = $request
                ->file('thumbnail')
                ->store('articles', 'public');
        }

        $article->update($data);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Artikel berhasil diupdate');
    }

    /**
     * Hapus artikel
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        $article->delete();

        return redirect('/admin/articles')
            ->with('success', 'Artikel berhasil dihapus');
    }

    public function exportPdf()
    {
        $articles = Article::latest()->get();

        $pdf = Pdf::loadView(
            'admin.articles.pdf',
            compact('articles')
        );

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download(
            'laporan-artikel-pt-alto-sentosa.pdf'
        );
    }

}
