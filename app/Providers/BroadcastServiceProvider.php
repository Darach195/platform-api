<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Laravel\Reverb\Events\MessageReceived;
use Laravel\Reverb\Events\WsConnected;
use Laravel\Reverb\Events\WsMessageReceived;
use Laravel\Reverb\Events\WsDisconnected;
use Laravel\Reverb\Servers\ReverbServer;

class BroadcastServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(WsConnected::class, function ($event) {
            $user = $event->socket->user();
            if ($user) {
                $event->socket->user_id = $user->id;
            }
        });

        Event::listen(WsMessageReceived::class, function ($event) {
            $data = json_decode($event->message, true);
            $type = $data['type'] ?? 'unknown';

            match ($type) {
                'join' => $this->handleJoin($event->socket, $data),
                'leave' => $this->handleLeave($event->socket, $data),
                'livestream:message' => $this->handleLiveStreamMessage($event->socket, $data),
                'livestream:gift' => $this->handleGift($event->socket, $data),
                'chat:message' => $this->handleChatMessage($event->socket, $data),
                default => null,
            };
        });

        Event::listen(WsDisconnected::class, function ($event) {
            $event->socket->leaveAllRooms();
        });
    }

    private function handleJoin($socket, $data): void
    {
        $room = $data['room'] ?? null;
        $id = $data['id'] ?? null;

        if ($room && $id) {
            $socket->joinRoom("{$room}:{$id}");
        }
    }

    private function handleLeave($socket, $data): void
    {
        $room = $data['room'] ?? null;
        $id = $data['id'] ?? null;

        if ($room && $id) {
            $socket->leaveRoom("{$room}:{$id}");
        }
    }

    private function handleLiveStreamMessage($socket, $data): void
    {
        $streamId = $data['stream_id'] ?? null;
        $content = $data['content'] ?? '';

        if (!$streamId || !$content) return;

        $userId = $socket->user_id ?? null;
        if (!$userId) {
            $socket->send(json_encode(['error' => 'Unauthorized']));
            return;
        }

        $message = \App\Models\LiveStreamMessage::create([
            'user_id' => $userId,
            'live_stream_id' => $streamId,
            'content' => $content,
        ]);

        $message->load('user');

        $socket->to("livestream:{$streamId}")->send(json_encode([
            'type' => 'livestream:message',
            'data' => $message,
        ]));
    }

    private function handleGift($socket, $data): void
    {
        $streamId = $data['stream_id'] ?? null;
        $giftType = $data['gift_type'] ?? 'heart';
        $quantity = $data['quantity'] ?? 1;

        if (!$streamId) return;

        $userId = $socket->user_id ?? null;
        if (!$userId) return;

        $giftValues = [
            'heart' => 1,
            'star' => 5,
            'rocket' => 10,
            'diamond' => 50,
        ];

        $value = ($giftValues[$giftType] ?? 0) * $quantity;

        $gift = \App\Models\LiveStreamGift::create([
            'sender_id' => $userId,
            'live_stream_id' => $streamId,
            'gift_type' => $giftType,
            'quantity' => $quantity,
            'value' => $value,
        ]);

        $gift->load('sender');

        \App\Models\LiveStream::where('id', $streamId)->increment('gift_value', $value);

        $socket->to("livestream:{$streamId}")->send(json_encode([
            'type' => 'livestream:gift',
            'data' => $gift,
        ]));
    }

    private function handleChatMessage($socket, $data): void
    {
        $conversationId = $data['conversation_id'] ?? null;
        $content = $data['content'] ?? '';
        $type = $data['type'] ?? 'text';

        if (!$conversationId || !$content) return;

        $userId = $socket->user_id ?? null;
        if (!$userId) return;

        $participant = \DB::table('conversation_participants')
            ->where('conversation_id', $conversationId)
            ->where('user_id', $userId)
            ->exists();

        if (!$participant) {
            $socket->send(json_encode(['error' => 'Not a participant']));
            return;
        }

        $message = \App\Models\Message::create([
            'conversation_id' => $conversationId,
            'user_id' => $userId,
            'content' => $content,
            'type' => $type,
        ]);

        $message->load('user');

        \App\Models\Conversation::where('id', $conversationId)->update([
            'last_message_id' => $message->id,
            'updated_at' => now(),
        ]);

        $socket->to("chat:{$conversationId}")->send(json_encode([
            'type' => 'chat:message',
            'data' => $message,
        ]));
    }
}