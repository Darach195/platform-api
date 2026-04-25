<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LiveStreamMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $liveStreamId,
        public array $message
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('livestream.' . $this->liveStreamId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
        ];
    }
}

class LiveStreamGift implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $liveStreamId,
        public array $gift
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('livestream.' . $this->liveStreamId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'gift' => $this->gift,
        ];
    }
}

class LiveStreamViewerJoined implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $liveStreamId,
        public array $viewer
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('livestream.' . $this->liveStreamId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'viewer' => $this->viewer,
        ];
    }
}

class VideoLiked implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $videoId,
        public array $user
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('video.' . $this->videoId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'user' => $this->user,
        ];
    }
}

class NewComment implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $videoId,
        public array $comment
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('video.' . $this->videoId),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'comment' => $this->comment,
        ];
    }
}