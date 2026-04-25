<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VideoEncodingService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.mux.api_key');
        $this->baseUrl = 'https://api.mux.com';
    }

    public function uploadVideo(string $fileUrl, array $metadata = []): array
    {
        try {
            $response = Http::withBasicAuth($this->apiKey, '')->post("{$this->baseUrl}/video/v1/uploads", [
                'new_asset_settings' => [
                    'playback_policy' => ['public'],
                    'encoding_tier' => 'baseline',
                ],
                'external_id' => $metadata['external_id'] ?? null,
                'metadata' => $metadata,
            ]);

            $data = $response->json();

            return [
                'upload_id' => $data['data']['id'],
                'url' => $data['data']['url'],
            ];
        } catch (\Exception $e) {
            Log::error('Mux upload error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getUploadStatus(string $uploadId): array
    {
        try {
            $response = Http::withBasicAuth($this->apiKey, '')->get("{$this->baseUrl}/video/v1/uploads/{$uploadId}");
            return $response->json()['data'];
        } catch (\Exception $e) {
            Log::error('Mux upload status error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getAsset(string $assetId): array
    {
        try {
            $response = Http::withBasicAuth($this->apiKey, '')->get("{$this->baseUrl}/video/v1/assets/{$assetId}");
            return $response->json()['data'];
        } catch (\Exception $e) {
            Log::error('Mux asset error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function deleteAsset(string $assetId): void
    {
        try {
            Http::withBasicAuth($this->apiKey, '')->delete("{$this->baseUrl}/video/v1/assets/{$assetId}");
        } catch (\Exception $e) {
            Log::error('Mux delete error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function generateThumbnail(string $assetId, int $time = 0): string
    {
        $asset = $this->getAsset($assetId);
        $playbackId = $asset['playback_ids'][0]['id'] ?? null;

        if (!$playbackId) {
            throw new \Exception('No playback ID found');
        }

        return "https://image.mux.com/{$playbackId}/thumbnail.jpg?time={$time}";
    }

    public function generateAnimatedGif(string $assetId, int $start, int $end): string
    {
        $asset = $this->getAsset($assetId);
        $playbackId = $asset['playback_ids'][0]['id'] ?? null;

        if (!$playbackId) {
            throw new \Exception('No playback ID found');
        }

        return "https://image.mux.com/{$playbackId}/animated.gif?start={$start}&end={$end}";
    }

    public function createSignedUrl(string $playbackId, int $expiresAt): string
    {
        $token = [
            'sub' => $playbackId,
            'exp' => $expiresAt,
        ];

        $signature = base64_encode(json_encode($token));

        return "https://stream.mux.com/{$playbackId}.m3u8?token={$signature}";
    }
}