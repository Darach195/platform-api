<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Events\LiveStreamMessage;
use App\Events\LiveStreamGift;
use App\Events\LiveStreamViewerJoined;
use App\Events\VideoLiked;
use App\Events\NewComment;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        LiveStreamMessage::class => [],
        LiveStreamGift::class => [],
        LiveStreamViewerJoined::class => [],
        VideoLiked::class => [],
        NewComment::class => [],
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}