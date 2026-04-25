<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function conversations(Request $request): JsonResponse
    {
        $conversations = $request->user()
            ->participants()
            ->with(['lastMessage', 'participants.user'])
            ->orderByDesc('conversations.updated_at')
            ->paginate(20);

        return response()->json($conversations);
    }

    public function createConversation(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $existing = Conversation::whereHas('participants', fn($q) => 
            $q->where('user_id', $request->user()->id)
        )->whereHas('participants', fn($q) => 
            $q->where('user_id', $request->user_id)
        )->where('type', 'direct')->first();

        if ($existing) {
            return response()->json($existing->load('participants.user', 'lastMessage'));
        }

        $conversation = Conversation::create(['type' => 'direct']);
        $conversation->participants()->createMany([
            ['user_id' => $request->user()->id],
            ['user_id' => $request->user_id],
        ]);

        return response()->json($conversation->load('participants.user'), 201);
    }

    public function showConversation(Request $request, Conversation $conversation): JsonResponse
    {
        $conversation->load(['participants.user', 'messages' => fn($q) => $q->latest()->paginate(50)]);

        $participant = $conversation->participants()->where('user_id', $request->user()->id)->first();
        if ($participant) {
            $participant->update(['last_read_at' => now()]);
        }

        return response()->json($conversation);
    }

    public function sendMessage(Request $request, Conversation $conversation): JsonResponse
    {
        $request->validate([
            'content' => 'required|string|max:5000',
            'type' => 'nullable|in:text,image,video,file',
            'attachment_url' => 'nullable|url',
        ]);

        if (!$conversation->participants()->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['error' => 'Not a participant'], 403);
        }

        $message = $conversation->messages()->create([
            'user_id' => $request->user()->id,
            'content' => $request->content,
            'type' => $request->type ?? 'text',
            'attachment_url' => $request->attachment_url,
        ]);

        $conversation->update([
            'last_message_id' => $message->id,
            'updated_at' => now(),
        ]);

        return response()->json($message->load('user'), 201);
    }

    public function markAsRead(Request $request, Conversation $conversation): JsonResponse
    {
        $participant = $conversation->participants()->where('user_id', $request->user()->id)->firstOrFail();
        $participant->update(['last_read_at' => now()]);

        return response()->json(['message' => 'Marked as read']);
    }

    public function leaveConversation(Request $request, Conversation $conversation): JsonResponse
    {
        if ($conversation->type === 'direct') {
            $conversation->delete();
        } else {
            $conversation->participants()->where('user_id', $request->user()->id)->delete();
        }

        return response()->json(null, 204);
    }

    public function createGroup(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'user_ids' => 'required|array|min:2',
            'user_ids.*' => 'exists:users,id',
        ]);

        $conversation = Conversation::create([
            'type' => 'group',
            'title' => $request->title,
        ]);

        $userIds = array_merge($request->user_ids, [$request->user()->id]);
        $conversation->participants()->createMany(
            array_map(fn($id) => ['user_id' => $id], $userIds)
        );

        return response()->json($conversation->load('participants.user'), 201);
    }
}