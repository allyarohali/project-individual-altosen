<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view(
            'admin.projects.index',
            compact('projects')
        );
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image',
            'description' => 'required',
            'content' => 'required'
        ]);

        $image = $request->file('image')
            ->store('projects', 'public');

        Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'image' => $image,
            'description' => $request->description,
            'content' => $request->content,
        ]);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan');
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view(
            'admin.projects.edit',
            compact('project')
        );
    }

    public function update(
        Request $request,
        string $id
    ) {

        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'content' => 'required'
        ]);

        $data = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'content' => $request->content
        ];

        if ($request->hasFile('image')) {

            $data['image'] = $request
                ->file('image')
                ->store('projects', 'public');
        }

        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diupdate');
    }

    public function destroy(string $id)
    {
        Project::findOrFail($id)->delete();

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil dihapus');
    }
}
