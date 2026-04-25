<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Models\Service;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    public function videos(Request $request): JsonResponse
    {
        $videos = Video::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($videos);
    }

    public function videoAction(Request $request, int $id): JsonResponse
    {
        $video = Video::findOrFail($id);

        match ($request->action) {
            'approve' => $video->update(['status' => 'active']),
            'hide' => $video->update(['status' => 'hidden']),
            'delete' => $video->delete(),
            'block' => $video->update(['status' => 'deleted']),
            default => response()->json(['error' => 'Invalid action'], 400),
        };

        return response()->json(['message' => "Video {$request->action}d"]);
    }

    public function services(Request $request): JsonResponse
    {
        $services = Service::with('user')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($services);
    }

    public function serviceAction(Request $request, int $id): JsonResponse
    {
        $service = Service::findOrFail($id);

        match ($request->action) {
            'approve' => $service->update(['status' => 'active']),
            'pause' => $service->update(['status' => 'paused']),
            'delete' => $service->delete(),
            default => response()->json(['error' => 'Invalid action'], 400),
        };

        return response()->json(['message' => "Service {$request->action}d"]);
    }

    public function projects(Request $request): JsonResponse
    {
        $projects = Project::with('client')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($projects);
    }

    public function projectAction(Request $request, int $id): JsonResponse
    {
        $project = Project::findOrFail($id);

        match ($request->action) {
            'close' => $project->update(['status' => 'cancelled']),
            'delete' => $project->delete(),
            default => response()->json(['error' => 'Invalid action'], 400),
        };

        return response()->json(['message' => "Project {$request->action}d"]);
    }

    public function reports(Request $request): JsonResponse
    {
        $reports = DB::table('content_reports')
            ->join('users', 'content_reports.reporter_id', '=', 'users.id')
            ->select('content_reports.*', 'users.name as reporter_name')
            ->orderByDesc('content_reports.created_at')
            ->paginate(20);

        return response()->json($reports);
    }

    public function resolveReport(Request $request, int $id): JsonResponse
    {
        DB::table('content_reports')->where('id', $id)->update([
            'status' => 'resolved',
            'resolved_at' => now(),
            'resolution' => $request->resolution ?? 'resolved',
        ]);

        return response()->json(['message' => 'Report resolved']);
    }
}