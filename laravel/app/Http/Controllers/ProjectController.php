<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::with(['client', 'bids'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $projects = $query->get();

        return view('projects.index', compact('projects'));
    }

    public function create(): View|RedirectResponse
    {
        if (!in_array(Auth::user()->role, ['klien', 'admin'])) {
            return redirect()->route('projects.index')->with('error', 'Hanya Klien yang dapat memposting proyek.');
        }

        return view('projects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (!in_array(Auth::user()->role, ['klien', 'admin'])) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'budget' => ['required', 'numeric', 'min:50000'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $project = Auth::user()->projects()->create($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Proyek berhasil dipublikasikan!');
    }

    public function show(Project $project): View
    {
        $project->load(['client', 'bids.developer']);

        return view('projects.show', compact('project'));
    }

    public function edit(Project $project): View
    {
        if (Auth::id() !== $project->client_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak berhak mengedit proyek ini.');
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        if (Auth::id() !== $project->client_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak berhak mengubah proyek ini.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'budget' => ['required', 'numeric', 'min:50000'],
            'deadline' => ['required', 'date'],
            'status' => ['required', 'in:open,in_progress,completed,cancelled'],
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)->with('success', 'Detail proyek diperbarui!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        if (Auth::id() !== $project->client_id && Auth::user()->role !== 'admin') {
            abort(403, 'Anda tidak berhak menghapus proyek ini.');
        }

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil dihapus.');
    }
}