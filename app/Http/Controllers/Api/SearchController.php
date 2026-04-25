<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function __construct(protected SearchService $searchService)
    {
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
            'type' => 'nullable|in:users,videos,services,projects',
        ]);

        $results = $this->searchService->search(
            $request->q,
            $request->type,
            $request->page ?? 1,
            $request->per_page ?? 20
        );

        return response()->json($results);
    }

    public function trending(): JsonResponse
    {
        $trending = $this->searchService->trending($request->limit ?? 10);
        return response()->json($trending);
    }

    public function recommendations(Request $request): JsonResponse
    {
        $recommendations = $this->searchService->getRecommendations(
            $request->user()->id,
            $request->limit ?? 20
        );

        return response()->json($recommendations);
    }

    public function hashtags(Request $request): JsonResponse
    {
        $request->validate([
            'q' => 'required|string|min:2|max:50',
        ]);

        $hashtags = $this->searchService->searchHashtags($request->q, $request->limit ?? 10);

        return response()->json($hashtags);
    }

    private function searchHashtags(string $query, int $limit): array
    {
        return \DB::table('videos')
            ->where('status', 'active')
            ->where('description', 'like', "%#{$query}%")
            ->selectRaw('SUBSTRING(description, LOCATE("#", description), LOCATE(" ", description, LOCATE("#", description)) - LOCATE("#", description)) as tag')
            ->groupBy('tag')
            ->orderByRaw('COUNT(*) DESC')
            ->limit($limit)
            ->get()
            ->toArray();
    }
}