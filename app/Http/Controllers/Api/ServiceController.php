<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $services = Service::with('user')
            ->where('status', 'active')
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->orderByDesc('rating')
            ->paginate(20);

        return response()->json($services);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1',
            'delivery_days' => 'required|integer|min:1',
            'category' => 'nullable|in:design,development,writing,video,music,business,other',
            'level' => 'nullable|in:basic,standard,premium',
        ]);

        $service = $request->user()->services()->create([
            ...$request->all(),
            'status' => 'active',
        ]);

        return response()->json($service, 201);
    }

    public function show(Service $service): JsonResponse
    {
        return response()->json($service->load('user'));
    }

    public function update(Request $request, Service $service): JsonResponse
    {
        $this->authorize('update', $service);
        $service->update($request->all());
        return response()->json($service);
    }

    public function destroy(Service $service): JsonResponse
    {
        $this->authorize('delete', $service);
        $service->delete();
        return response()->json(null, 204);
    }

    public function order(Request $request, Service $service): JsonResponse
    {
        $request->validate([
            'requirements' => 'nullable|string|max:2000',
        ]);

        $order = $service->orders()->create([
            'buyer_id' => $request->user()->id,
            'requirements' => $request->requirements,
            'amount' => $service->price,
            'status' => 'pending',
        ]);

        $service->increment('orders_count');

        return response()->json($order, 201);
    }

    public function review(Request $request, Service $service): JsonResponse
    {
        $request->validate([
            'order_id' => 'required|exists:service_orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'content' => 'nullable|string|max:1000',
        ]);

        $order = ServiceOrder::where('id', $request->order_id)
            ->where('service_id', $service->id)
            ->where('buyer_id', $request->user()->id)
            ->where('status', 'completed')
            ->firstOrFail();

        $review = $service->reviews()->create([
            'order_id' => $request->order_id,
            'reviewer_id' => $request->user()->id,
            'reviewee_id' => $service->user_id,
            'rating' => $request->rating,
            'content' => $request->content,
        ]);

        $service->update(['rating' => $service->reviews()->avg('rating')]);

        return response()->json($review, 201);
    }
}