<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $users = User::when($request->search, fn($q) => $q->where('name', 'like', "%{$request->search}%")
            ->orWhere('email', 'like', "%{$request->search}%"))
            ->when($request->is_creator, fn($q) => $q->where('is_creator', true))
            ->when($request->is_verified, fn($q) => $q->where('is_verified', true))
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($users);
    }

    public function show(int $id): JsonResponse
    {
        $user = User::with(['videos', 'services', 'clientProjects'])->findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'is_verified' => 'sometimes|boolean',
            'is_creator' => 'sometimes|boolean',
        ]);

        $user->update($request->all());

        return response()->json($user);
    }

    public function destroy(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(null, 204);
    }

    public function verify(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => true]);
        return response()->json(['message' => 'User verified', 'user' => $user]);
    }

    public function changePassword(Request $request, int $id): JsonResponse
    {
        $request->validate(['password' => 'required|string|min:8']);

        $user = User::findOrFail($id);
        $user->update(['password' => Hash::make($request->password)]);

        return response()->json(['message' => 'Password changed']);
    }
}