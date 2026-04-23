<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProjectContactMail;
use App\Services\ProjectCacheService;

class ProjectController extends Controller
{
    protected $cache;

    public function __construct(ProjectCacheService $cache)
    {
        $this->cache = $cache;
    }

    /* ============================================================
     |  PUBLIC PAGES
     |============================================================ */

    // Public list with search + filters + charts + caching
    public function publicIndex(Request $request)
    {
        // Cached project list
        $projects = $this->cache->publicProjects($request->getQueryString());

        // Chart 1: Phase Distribution
        $phaseCounts = Project::select('phase')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('phase')
            ->pluck('total', 'phase');

        // Chart 2: Active vs Completed
        $activeCount = Project::where('phase', '!=', 'complete')->count();
        $completedCount = Project::where('phase', 'complete')->count();

        return view('public.projects.index', [
            'projects'        => $projects,
            'phaseCounts'     => $phaseCounts,
            'activeCount'     => $activeCount,
            'completedCount'  => $completedCount,
        ]);
    }

    // Public project details (cached)
    public function publicShow($pid)
    {
        $project = $this->cache->publicProjectDetails($pid);

        return view('public.projects.show', compact('project'));
    }

    // Public contact form
    public function publicContactForm($pid)
    {
        $project = Project::with('user')->where('pid', $pid)->firstOrFail();

        return view('public.projects.contact', compact('project'));
    }

    // Public contact form submission
    public function publicContactSend(Request $request, $pid)
    {
        $project = Project::with('user')->where('pid', $pid)->firstOrFail();

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Mail::to($project->user->email)->send(
            new ProjectContactMail(
                $project,
                $data['name'],
                $data['email'],
                $data['message']
            )
        );

        return redirect()
            ->route('projects.public.show', $project->pid)
            ->with('success', 'Your message has been sent to the project owner.');
    }


    /* ============================================================
     |  PRIVATE (AUTHENTICATED) PAGES
     |============================================================ */

    // Private list with search + filters + caching
    public function index(Request $request)
    {
        $projects = $this->cache->userProjects(Auth::id(), $request->getQueryString());

        return view('projects.index', compact('projects'));
    }

    // Private project details (cached)
    public function show($pid)
    {
        $project = $this->cache->privateProjectDetails($pid, Auth::id());

        return view('projects.show', compact('project'));
    }

    // Create form
    public function create()
    {
        return view('projects.create');
    }

    // Store new project
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'phase'             => 'required|string|max:50',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:500',
            'full_description'  => 'nullable|string',
        ]);

        $data['uid'] = Auth::id();

        $project = Project::create($data);

        // Invalidate caches
        $this->cache->invalidateProject($project);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully.');
    }

    // Edit form
    public function edit($pid)
    {
        $project = Project::where('pid', $pid)
            ->where('uid', Auth::id())
            ->firstOrFail();

        return view('projects.edit', compact('project'));
    }

    // Update project
    public function update(Request $request, $pid)
    {
        $project = Project::where('pid', $pid)
            ->where('uid', Auth::id())
            ->firstOrFail();

        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'phase'             => 'required|string|max:50',
            'start_date'        => 'required|date',
            'end_date'          => 'nullable|date|after_or_equal:start_date',
            'short_description' => 'required|string|max:500',
            'full_description'  => 'nullable|string',
        ]);

        $project->update($data);

        // Invalidate caches
        $this->cache->invalidateProject($project);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully.');
    }

    // Delete project
    public function destroy($pid)
    {
        $project = Project::where('pid', $pid)
            ->where('uid', Auth::id())
            ->firstOrFail();

        $project->delete();

        // Invalidate caches
        $this->cache->invalidateProject($project);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
