<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projects = Project::with('client')
            ->where('status', 'open')
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'type' => 'nullable|in:fixed,hourly',
            'category' => 'nullable|in:design,development,writing,video,music,business,other',
            'experience_level' => 'nullable|in:entry,intermediate,expert',
            'expires_at' => 'nullable|date',
        ]);

        $project = $request->user()->clientProjects()->create($request->all());

        return response()->json($project, 201);
    }

    public function show(Project $project): JsonResponse
    {
        return response()->json($project->load('client'));
    }

    public function update(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);
        $project->update($request->all());
        return response()->json($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);
        $project->delete();
        return response()->json(null, 204);
    }

    public function proposal(Request $request, Project $project): JsonResponse
    {
        $request->validate([
            'cover_letter' => 'required|string|max:5000',
            'bid_amount' => 'required|numeric|min:1',
            'delivery_days' => 'required|integer|min:1',
        ]);

        $proposal = $project->proposals()->create([
            'freelancer_id' => $request->user()->id,
            'cover_letter' => $request->cover_letter,
            'bid_amount' => $request->bid_amount,
            'delivery_days' => $request->delivery_days,
            'status' => 'pending',
        ]);

        $project->increment('proposals_count');

        return response()->json($proposal, 201);
    }
}