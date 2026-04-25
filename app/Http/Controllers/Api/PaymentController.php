<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    public function createAccount(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $result = $this->paymentService->createConnectedAccount($request->email);

        $request->user()->update(['stripe_account_id' => $result['account_id']]);

        return response()->json($result);
    }

    public function createAccountLink(Request $request): JsonResponse
    {
        $accountId = $request->user()->stripe_account_id;

        if (!$accountId) {
            return response()->json(['error' => 'No connected account found'], 400);
        }

        $url = $this->paymentService->createAccountLink(
            $accountId,
            config('app.url') . '/api/payments/stripe/refresh',
            config('app.url') . '/api/payments/stripe/return'
        );

        return response()->json(['url' => $url]);
    }

    public function getAccountStatus(Request $request): JsonResponse
    {
        $accountId = $request->user()->stripe_account_id;

        if (!$accountId) {
            return response()->json(['error' => 'No connected account found'], 400);
        }

        $status = $this->paymentService->getAccountStatus($accountId);

        return response()->json($status);
    }

    public function createPaymentIntent(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:100',
            'connected_account_id' => 'nullable|string',
        ]);

        $result = $this->paymentService->createPaymentIntent(
            $request->amount,
            $request->currency ?? 'usd',
            $request->connected_account_id,
            [
                'user_id' => $request->user()->id,
                'type' => 'service_order',
            ]
        );

        return response()->json($result);
    }

    public function createEscrowPayment(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:100',
            'connected_account_id' => 'required|string',
            'order_id' => 'required|integer',
        ]);

        $result = $this->paymentService->createEscrowPayment(
            $request->amount,
            $request->currency ?? 'usd',
            $request->connected_account_id,
            $request->order_id
        );

        return response()->json($result);
    }

    public function releaseEscrow(Request $request): JsonResponse
    {
        $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        $result = $this->paymentService->releaseEscrow($request->payment_intent_id);

        return response()->json($result);
    }

    public function createPayout(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|integer|min:100',
        ]);

        $accountId = $request->user()->stripe_account_id;

        if (!$accountId) {
            return response()->json(['error' => 'No connected account found'], 400);
        }

        $result = $this->paymentService->createPayout(
            $accountId,
            $request->amount,
            $request->currency ?? 'usd'
        );

        return response()->json($result);
    }

    public function getBalance(Request $request): JsonResponse
    {
        $accountId = $request->user()->stripe_account_id;

        $balance = $this->paymentService->getBalance($accountId);

        return response()->json($balance);
    }

    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('stripe-signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                $endpointSecret
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentSucceeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handlePaymentFailed($event->data->object);
                break;
            case 'account.updated':
                $this->handleAccountUpdated($event->data->object);
                break;
            case 'payout.paid':
                $this->handlePayoutPaid($event->data->object);
                break;
        }

        return response()->json(['received' => true]);
    }

    protected function handlePaymentSucceeded($paymentIntent): void
    {
        Log::info('Payment succeeded: ' . $paymentIntent->id);
    }

    protected function handlePaymentFailed($paymentIntent): void
    {
        Log::info('Payment failed: ' . $paymentIntent->id);
    }

    protected function handleAccountUpdated($account): void
    {
        Log::info('Account updated: ' . $account->id);
    }

    protected function handlePayoutPaid($payout): void
    {
        Log::info('Payout paid: ' . $payout->id);
    }
}