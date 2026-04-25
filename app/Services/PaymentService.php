<?php

namespace App\Services;

use Stripe\StripeClient;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    protected StripeClient $stripe;
    protected float $platformFeePercent = 10;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createConnectedAccount(string $email, string $country = 'US'): array
    {
        try {
            $account = $this->stripe->accounts->create([
                'type' => 'express',
                'email' => $email,
                'capabilities' => [
                    'card_payments' => ['requested' => true],
                    'transfers' => ['requested' => true],
                ],
            ]);

            return [
                'account_id' => $account->id,
                'email' => $email,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe create account error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function createAccountLink(string $accountId, string $refreshUrl, string $returnUrl): string
    {
        try {
            $accountLink = $this->stripe->accountLinks->create([
                'account' => $accountId,
                'refresh_url' => $refreshUrl,
                'return_url' => $returnUrl,
                'type' => 'account_onboarding',
            ]);

            return $accountLink->url;
        } catch (ApiErrorException $e) {
            Log::error('Stripe account link error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function createPaymentIntent(
        int $amount,
        string $currency = 'usd',
        ?string $connectedAccountId = null,
        ?string $metadata = []
    ): array {
        try {
            $applicationFeeAmount = (int) ($amount * ($this->platformFeePercent / 100));

            $params = [
                'amount' => $amount,
                'currency' => $currency,
                'application_fee_amount' => $applicationFeeAmount,
                'metadata' => $metadata,
            ];

            if ($connectedAccountId) {
                $params['transfer_data'] = [
                    'destination' => $connectedAccountId,
                ];
            }

            $paymentIntent = $this->stripe->paymentIntents->create($params);

            return [
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
                'amount' => $amount,
                'application_fee' => $applicationFeeAmount,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe payment intent error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function createEscrowPayment(
        int $amount,
        string $currency,
        string $connectedAccountId,
        string $orderId
    ): array {
        try {
            $applicationFeeAmount = (int) ($amount * ($this->platformFeePercent / 100));

            $paymentIntent = $this->stripe->paymentIntents->create([
                'amount' => $amount,
                'currency' => $currency,
                'application_fee_amount' => $applicationFeeAmount,
                'transfer_data' => [
                    'destination' => $connectedAccountId,
                ],
                'metadata' => [
                    'order_id' => $orderId,
                    'type' => 'escrow',
                ],
                'payment_method_types' => ['card'],
            ]);

            return [
                'client_secret' => $paymentIntent->client_secret,
                'payment_intent_id' => $paymentIntent->id,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe escrow payment error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function releaseEscrow(string $paymentIntentId): array
    {
        try {
            $transfer = $this->stripe->transfers->create([
                'amount' => 0,
                'currency' => 'usd',
                'destination' => '',
                'source_transaction' => $paymentIntentId,
            ]);

            return [
                'transfer_id' => $transfer->id,
                'status' => 'released',
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe release escrow error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function createPayout(string $connectedAccountId, int $amount, string $currency = 'usd'): array
    {
        try {
            $payout = $this->stripe->payouts->create([
                'amount' => $amount,
                'currency' => $currency,
            ], ['stripe_account' => $connectedAccountId]);

            return [
                'payout_id' => $payout->id,
                'amount' => $payout->amount,
                'status' => $payout->status,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe payout error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getAccountStatus(string $accountId): array
    {
        try {
            $account = $this->stripe->accounts->retrieve($accountId);

            return [
                'id' => $account->id,
                'charges_enabled' => $account->charges_enabled,
                'payouts_enabled' => $account->payouts_enabled,
                'details_submitted' => $account->details_submitted,
                'requirements' => $account->requirements,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe account status error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getBalance(string $accountId = null): array
    {
        try {
            $params = $accountId ? ['stripe_account' => $accountId] : [];
            $balance = $this->stripe->balance->retrieve($params);

            return [
                'available' => $balance->available,
                'pending' => $balance->pending,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe balance error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function refundPayment(string $paymentIntentId, ?int $amount = null): array
    {
        try {
            $params = ['payment_intent' => $paymentIntentId];
            if ($amount) {
                $params['amount'] = $amount;
            }

            $refund = $this->stripe->refunds->create($params);

            return [
                'refund_id' => $refund->id,
                'amount' => $refund->amount,
                'status' => $refund->status,
            ];
        } catch (ApiErrorException $e) {
            Log::error('Stripe refund error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function setPlatformFeePercent(float $percent): void
    {
        $this->platformFeePercent = $percent;
    }
}