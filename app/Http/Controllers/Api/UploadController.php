<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UploadController extends Controller
{
    public function video(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|file|mimetypes:video/mp4,video/webm,video/quicktime|max:512000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('video')->store('videos', 's3');

        return response()->json([
            'url' => Storage::disk('s3')->url($path),
            'path' => $path,
        ]);
    }

    public function image(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('image')->store('images', 's3');

        return response()->json([
            'url' => Storage::disk('s3')->url($path),
            'path' => $path,
        ]);
    }

    public function avatar(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'avatar' => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('avatar')->store('avatars', 's3');

        $request->user()->update(['avatar' => Storage::disk('s3')->url($path)]);

        return response()->json([
            'url' => Storage::disk('s3')->url($path),
        ]);
    }

    public function cover(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'cover' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $path = $request->file('cover')->store('covers', 's3');

        $request->user()->update(['cover_image' => Storage::disk('s3')->url($path)]);

        return response()->json([
            'url' => Storage::disk('s3')->url($path),
        ]);
    }
}