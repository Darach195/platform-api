<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Video;
use App\Models\Service;
use App\Models\Project;
use App\Models\ServiceOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function stats(): JsonResponse
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'creators' => User::where('is_creator', true)->count(),
                'verified' => User::where('is_verified', true)->count(),
                'new_today' => User::whereDate('created_at', today())->count(),
            ],
            'videos' => [
                'total' => Video::count(),
                'active' => Video::where('status', 'active')->count(),
                'views_today' => Video::sum('views_count'),
            ],
            'services' => [
                'total' => Service::count(),
                'active' => Service::where('status', 'active')->count(),
                'total_orders' => ServiceOrder::count(),
            ],
            'projects' => [
                'total' => Project::count(),
                'open' => Project::where('status', 'open')->count(),
            ],
            'revenue' => [
                'total_earnings' => DB::table('transactions')
                    ->where('type', 'service_payment')
                    ->where('status', 'completed')
                    ->sum('amount'),
                'today' => DB::table('transactions')
                    ->where('type', 'service_payment')
                    ->where('status', 'completed')
                    ->whereDate('created_at', today())
                    ->sum('amount'),
            ],
        ];

        return response()->json($stats);
    }

    public function chart(Request $request): JsonResponse
    {
        $request->validate([
            'period' => 'nullable|in:7d,30d,90d,1y',
        ]);

        $days = match ($request->period) {
            '7d' => 7,
            '30d' => 30,
            '90d' => 90,
            '1y' => 365,
            default => 30,
        };

        $users = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $videos = Video::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json(['users' => $users, 'videos' => $videos]);
    }

    public function recentActivity(): JsonResponse
    {
        $recentUsers = User::latest()->limit(10)->get();
        $recentVideos = Video::latest()->limit(10)->get();
        $recentProjects = Project::latest()->limit(10)->get();

        return response()->json([
            'users' => $recentUsers,
            'videos' => $recentVideos,
            'projects' => $recentProjects,
        ]);
    }
}