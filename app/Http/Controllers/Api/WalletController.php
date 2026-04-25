<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0, 'pending_balance' => 0, 'lifetime_earnings' => 0]
        );

        return response()->json($wallet);
    }

    public function deposit(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0, 'pending_balance' => 0, 'lifetime_earnings' => 0]
        );

        $wallet->increment('balance', $request->amount);

        Transaction::create([
            'user_id' => $request->user()->id,
            'type' => 'deposit',
            'amount' => $request->amount,
            'status' => 'completed',
            'description' => 'Wallet deposit',
        ]);

        return response()->json($wallet);
    }

    public function withdraw(Request $request): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'required|string',
            'account_details' => 'required|string|max:500',
        ]);

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0, 'pending_balance' => 0, 'lifetime_earnings' => 0]
        );

        if ($wallet->balance < $request->amount) {
            return response()->json(['error' => 'Insufficient balance'], 400);
        }

        $wallet->decrement('balance', $request->amount);

        Transaction::create([
            'user_id' => $request->user()->id,
            'type' => 'withdrawal',
            'amount' => $request->amount,
            'status' => 'pending',
            'description' => 'Withdrawal request',
        ]);

        return response()->json(['message' => 'Withdrawal requested', 'wallet' => $wallet]);
    }

    public function transactions(Request $request): JsonResponse
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json($transactions);
    }
}