<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $videos = Video::with('user')
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($videos);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'video_url' => 'required|url',
            'thumbnail_url' => 'nullable|url',
            'description' => 'nullable|string|max:1000',
            'duration' => 'nullable|integer',
        ]);

        $video = $request->user()->videos()->create($request->all());

        return response()->json($video, 201);
    }

    public function show(Video $video): JsonResponse
    {
        $video->increment('views_count');
        return response()->json($video->load('user'));
    }

    public function update(Request $request, Video $video): JsonResponse
    {
        $this->authorize('update', $video);

        $video->update($request->all());

        return response()->json($video);
    }

    public function destroy(Video $video): JsonResponse
    {
        $this->authorize('delete', $video);
        $video->delete();
        return response()->json(null, 204);
    }

    public function like(Request $request, Video $video): JsonResponse
    {
        $like = $video->likes()->where('user_id', $request->user()->id)->first();

        if ($like) {
            $like->delete();
            $video->decrement('likes_count');
            return response()->json(['liked' => false]);
        }

        $video->likes()->create(['user_id' => $request->user()->id]);
        $video->increment('likes_count');
        return response()->json(['liked' => true]);
    }

    public function comment(Request $request, Video $video): JsonResponse
    {
        $request->validate(['content' => 'required|string|max:1000']);

        $comment = $video->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        $video->increment('comments_count');

        return response()->json($comment, 201);
    }
}