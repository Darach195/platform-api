<?php

namespace App\Jobs;

use App\Models\Video;
use App\Services\VideoEncodingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessVideoUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Video $video,
        public string $muxAssetId
    ) {
    }

    public function handle(VideoEncodingService $encodingService): void
    {
        try {
            $asset = $encodingService->getAsset($this->muxAssetId);

            if ($asset['status'] === 'ready') {
                $playbackId = $asset['playback_ids'][0]['id'] ?? null;
                $duration = $asset['duration'] ?? null;

                $this->video->update([
                    'status' => 'active',
                    'video_url' => "https://stream.mux.com/{$playbackId}.m3u8",
                    'thumbnail_url' => $encodingService->generateThumbnail($this->muxAssetId),
                    'duration' => $duration,
                ]);

                Log::info("Video processed successfully: {$this->video->id}");
            }
        } catch (\Exception $e) {
            Log::error("Video processing failed: {$e->getMessage()}");
            $this->video->update(['status' => 'failed']);
        }
    }
}

class DeleteVideoAsset implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public string $muxAssetId
    ) {
    }

    public function handle(VideoEncodingService $encodingService): void
    {
        try {
            $encodingService->deleteAsset($this->muxAssetId);
            Log::info("Mux asset deleted: {$this->muxAssetId}");
        } catch (\Exception $e) {
            Log::error("Failed to delete Mux asset: {$e->getMessage()}");
        }
    }
}