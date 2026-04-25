<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
            ->orWhere('username', 'like', "%{$request->search}%"))
            ->when($request->is_creator, fn($q) => $q->where('is_creator', true))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($users);
    }

    public function show(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();

        return response()->json($user);
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:30|unique:users,username,' . $request->user()->id,
            'bio' => 'sometimes|string|max:500',
            'location' => 'sometimes|string|max:255',
            'website' => 'sometimes|url|max:255',
            'facebook' => 'sometimes|string|max:255',
            'twitter' => 'sometimes|string|max:255',
            'instagram' => 'sometimes|string|max:255',
            'youtube' => 'sometimes|string|max:255',
            'is_creator' => 'sometimes|boolean',
        ]);

        $request->user()->update($request->all());

        return response()->json($request->user());
    }

    public function videos(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();
        
        $videos = $user->videos()
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($videos);
    }

    public function services(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();
        
        $services = $user->services()
            ->where('status', 'active')
            ->orderByDesc('rating')
            ->paginate(20);

        return response()->json($services);
    }

    public function follow(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();

        if ($user->id === $request->user()->id) {
            return response()->json(['error' => 'Cannot follow yourself'], 400);
        }

        $request->user()->following()->toggle([$user->id]);

        return response()->json([
            'following' => $request->user()->following()->contains($user->id),
            'followers_count' => $user->followers()->count(),
        ]);
    }

    public function followers(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();

        return response()->json($user->followers()->paginate(20));
    }

    public function following(Request $request, string $username): JsonResponse
    {
        $user = User::where('username', $username)->orWhere('id', $username)->firstOrFail();

        return response()->json($user->following()->paginate(20));
    }
}