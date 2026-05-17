<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Halaman publik: tampilkan semua project.
     */
    public function index()
    {
        $projects = Project::latest()->get();
        return view('projects.index', compact('projects'));
    }

    /**
     * Admin: dashboard dengan list & total project.
     */
    public function dashboard()
    {
        $projects = Project::latest()->get();
        $total    = $projects->count();
        return view('admin.dashboard', compact('projects', 'total'));
    }

    /**
     * Admin: form tambah project.
     */
    public function create()
    {
        return view('admin.projects.create');
    }

    /**
     * Admin: simpan project baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|string|max:255',
            'link'        => 'nullable|url|max:255',
        ]);

        Project::create($request->only('title', 'description', 'image_url', 'link'));

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil ditambahkan!');
    }

    /**
     * Admin: form edit project (Route Model Binding).
     */
    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Admin: update project (Route Model Binding).
     */
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|string|max:255',
            'link'        => 'nullable|url|max:255',
        ]);

        $project->update($request->only('title', 'description', 'image_url', 'link'));

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil diupdate!');
    }

    /**
     * Admin: hapus project (Route Model Binding).
     */
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil dihapus!');
    }
}
