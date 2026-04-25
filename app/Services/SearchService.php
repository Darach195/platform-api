<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class SearchService
{
    public function search(string $query, ?string $type = null, int $page = 1, int $perPage = 20): array
    {
        $cacheKey = "search:{$query}:{$type}:{$page}";

        return Cache::remember($cacheKey, 60, function () use ($query, $type, $page, $perPage) {
            $results = [];

            if (!$type || $type === 'users') {
                $results['users'] = $this->searchUsers($query, $page, $perPage);
            }

            if (!$type || $type === 'videos') {
                $results['videos'] = $this->searchVideos($query, $page, $perPage);
            }

            if (!$type || $type === 'services') {
                $results['services'] = $this->searchServices($query, $page, $perPage);
            }

            if (!$type || $type === 'projects') {
                $results['projects'] = $this->searchProjects($query, $page, $perPage);
            }

            return $results;
        });
    }

    public function searchUsers(string $query, int $page = 1, int $perPage = 20): array
    {
        return DB::table('users')
            ->select(['id', 'name', 'username', 'avatar', 'bio', 'is_verified', 'is_creator'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('username', 'like', "%{$query}%")
                    ->orWhere('bio', 'like', "%{$query}%");
            })
            ->orderByDesc('is_verified')
            ->orderByDesc('created_at')
            ->paginate($perPage, ['*'], 'page', $page)
            ->toArray();
    }

    public function searchVideos(string $query, int $page = 1, int $perPage = 20): array
    {
        return DB::table('videos')
            ->join('users', 'videos.user_id', '=', 'users.id')
            ->select([
                'videos.id',
                'videos.user_id',
                'videos.video_url',
                'videos.thumbnail_url',
                'videos.description',
                'videos.likes_count',
                'videos.views_count',
                'videos.created_at',
                'users.name as user_name',
                'users.username as user_username',
                'users.avatar as user_avatar',
            ])
            ->where('videos.status', 'active')
            ->where('videos.description', 'like', "%{$query}%")
            ->orderByDesc('videos.views_count')
            ->orderByDesc('videos.created_at')
            ->paginate($perPage, ['*'], 'page', $page)
            ->toArray();
    }

    public function searchServices(string $query, int $page = 1, int $perPage = 20): array
    {
        return DB::table('services')
            ->join('users', 'services.user_id', '=', 'users.id')
            ->select([
                'services.id',
                'services.user_id',
                'services.title',
                'services.description',
                'services.price',
                'services.category',
                'services.level',
                'services.orders_count',
                'services.rating',
                'users.name as user_name',
                'users.username as user_username',
                'users.avatar as user_avatar',
            ])
            ->where('services.status', 'active')
            ->where(function ($q) use ($query) {
                $q->where('services.title', 'like', "%{$query}%")
                    ->orWhere('services.description', 'like', "%{$query}%")
                    ->orWhere('services.category', 'like', "%{$query}%");
            })
            ->orderByDesc('services.rating')
            ->orderByDesc('services.orders_count')
            ->paginate($perPage, ['*'], 'page', $page)
            ->toArray();
    }

    public function searchProjects(string $query, int $page = 1, int $perPage = 20): array
    {
        return DB::table('projects')
            ->join('users', 'projects.client_id', '=', 'users.id')
            ->select([
                'projects.id',
                'projects.client_id',
                'projects.title',
                'projects.description',
                'projects.budget_min',
                'projects.budget_max',
                'projects.type',
                'projects.category',
                'projects.experience_level',
                'projects.proposals_count',
                'projects.status',
                'projects.expires_at',
                'users.name as client_name',
                'users.username as client_username',
                'users.avatar as client_avatar',
            ])
            ->where('projects.status', 'open')
            ->where(function ($q) use ($query) {
                $q->where('projects.title', 'like', "%{$query}%")
                    ->orWhere('projects.description', 'like', "%{$query}%")
                    ->orWhere('projects.category', 'like', "%{$query}%");
            })
            ->orderByDesc('projects.created_at')
            ->paginate($perPage, ['*'], 'page', $page)
            ->toArray();
    }

    public function trending(int $limit = 10): array
    {
        return Cache::remember('trending', 300, function () use ($limit) {
            return [
                'videos' => DB::table('videos')
                    ->where('status', 'active')
                    ->orderByDesc('views_count')
                    ->limit($limit)
                    ->get(),
                'hashtags' => DB::table('videos')
                    ->where('status', 'active')
                    ->where('description', 'like', '%#%')
                    ->selectRaw('LEFT(description, LOCATE(" ", description) - 1) as tag')
                    ->groupBy('tag')
                    ->orderByRaw('COUNT(*) DESC')
                    ->limit($limit)
                    ->get(),
            ];
        });
    }

    public function getRecommendations(int $userId, int $limit = 20): array
    {
        return Cache::remember("recommendations:{$userId}", 600, function () use ($userId, $limit) {
            return [
                'users' => DB::table('user_follows')
                    ->join('users', 'user_follows.following_id', '=', 'users.id')
                    ->where('user_follows.follower_id', $userId)
                    ->select('users.*')
                    ->inRandomOrder()
                    ->limit($limit)
                    ->get(),
                'videos' => DB::table('videos')
                    ->join('user_follows', 'videos.user_id', '=', 'user_follows.following_id')
                    ->where('user_follows.follower_id', $userId)
                    ->where('videos.status', 'active')
                    ->select('videos.*')
                    ->inRandomOrder()
                    ->limit($limit)
                    ->get(),
                'services' => DB::table('services')
                    ->where('status', 'active')
                    ->orderByDesc('rating')
                    ->orderByDesc('orders_count')
                    ->limit($limit)
                    ->get(),
            ];
        });
    }

    public function clearCache(string $query): void
    {
        Cache::forget("search:{$query}:users:1");
        Cache::forget("search:{$query}:videos:1");
        Cache::forget("search:{$query}:services:1");
        Cache::forget("search:{$query}:projects:1");
    }
}