<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LiveStream;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LiveStreamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $streams = LiveStream::with('user')
            ->where('status', 'live')
            ->orderByDesc('viewer_count')
            ->paginate(20);

        return response()->json($streams);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $stream = $request->user()->liveStreams()->create([
            'title' => $request->title,
            'description' => $request->description,
            'stream_key' => Str::random(32),
            'status' => 'pending',
        ]);

        return response()->json($stream, 201);
    }

    public function show(LiveStream $livestream): JsonResponse
    {
        return response()->json($livestream->load('user'));
    }

    public function destroy(LiveStream $livestream): JsonResponse
    {
        $this->authorize('delete', $livestream);
        $livestream->delete();
        return response()->json(null, 204);
    }

    public function join(Request $request, LiveStream $livestream): JsonResponse
    {
        $livestream->viewers()->firstOrCreate(['user_id' => $request->user()->id]);
        $livestream->increment('viewer_count');

        return response()->json(['viewer_count' => $livestream->viewer_count]);
    }

    public function message(Request $request, LiveStream $livestream): JsonResponse
    {
        $request->validate(['content' => 'required|string|max:500']);

        $message = $livestream->messages()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
        ]);

        return response()->json($message->load('user'));
    }

    public function gift(Request $request, LiveStream $livestream): JsonResponse
    {
        $request->validate([
            'gift_type' => 'required|string',
            'quantity' => 'nullable|integer|min:1',
        ]);

        $giftValues = [
            'heart' => 1,
            'star' => 5,
            'rocket' => 10,
            'diamond' => 50,
        ];

        $type = $request->gift_type;
        $quantity = $request->quantity ?? 1;
        $value = ($giftValues[$type] ?? 0) * $quantity;

        $livestream->gifts()->create([
            'sender_id' => $request->user()->id,
            'gift_type' => $type,
            'quantity' => $quantity,
            'value' => $value,
        ]);

        $livestream->increment('gift_value', $value);

        return response()->json(['gift_value' => $livestream->gift_value, 'value' => $value]);
    }
}