<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VideoController;
use App\Http\Controllers\Api\LiveStreamController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\SearchController;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::put('/auth/update', [AuthController::class, 'update']);

    Route::post('/upload/video', [UploadController::class, 'video']);
    Route::post('/upload/image', [UploadController::class, 'image']);
    Route::post('/upload/avatar', [UploadController::class, 'avatar']);
    Route::post('/upload/cover', [UploadController::class, 'cover']);

    Route::get('/profiles', [ProfileController::class, 'index']);
    Route::get('/profiles/{username}', [ProfileController::class, 'show']);
    Route::put('/profiles', [ProfileController::class, 'update']);
    Route::get('/profiles/{username}/videos', [ProfileController::class, 'videos']);
    Route::get('/profiles/{username}/services', [ProfileController::class, 'services']);
    Route::post('/profiles/{username}/follow', [ProfileController::class, 'follow']);
    Route::get('/profiles/{username}/followers', [ProfileController::class, 'followers']);
    Route::get('/profiles/{username}/following', [ProfileController::class, 'following']);

    Route::apiResource('videos', VideoController::class);
    Route::post('videos/{video}/like', [VideoController::class, 'like']);
    Route::post('videos/{video}/comment', [VideoController::class, 'comment']);

    Route::apiResource('livestreams', LiveStreamController::class);
    Route::post('livestreams/{livestream}/join', [LiveStreamController::class, 'join']);
    Route::post('livestreams/{livestream}/message', [LiveStreamController::class, 'message']);
    Route::post('livestreams/{livestream}/gift', [LiveStreamController::class, 'gift']);

    Route::apiResource('services', ServiceController::class);
    Route::post('services/{service}/order', [ServiceController::class, 'order']);
    Route::post('services/{service}/review', [ServiceController::class, 'review']);

    Route::apiResource('projects', ProjectController::class);
    Route::post('projects/{project}/proposal', [ProjectController::class, 'proposal']);

    Route::get('wallet', [WalletController::class, 'show']);
    Route::post('wallet/deposit', [WalletController::class, 'deposit']);
    Route::post('wallet/withdraw', [WalletController::class, 'withdraw']);
    Route::get('transactions', [WalletController::class, 'transactions']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::get('notifications/{id}', [NotificationController::class, 'show']);
    Route::post('notifications/mark-as-read', [NotificationController::class, 'markAsRead']);
    Route::delete('notifications/{id}', [NotificationController::class, 'delete']);

    Route::post('/payments/account', [PaymentController::class, 'createAccount']);
    Route::post('/payments/account-link', [PaymentController::class, 'createAccountLink']);
    Route::get('/payments/account-status', [PaymentController::class, 'getAccountStatus']);
    Route::post('/payments/payment-intent', [PaymentController::class, 'createPaymentIntent']);
    Route::post('/payments/escrow', [PaymentController::class, 'createEscrowPayment']);
    Route::post('/payments/release-escrow', [PaymentController::class, 'releaseEscrow']);
    Route::post('/payments/payout', [PaymentController::class, 'createPayout']);
    Route::get('/payments/balance', [PaymentController::class, 'getBalance']);
    Route::post('/payments/webhook', [PaymentController::class, 'webhook']);

    Route::get('/search', [SearchController::class, 'search']);
    Route::get('/search/trending', [SearchController::class, 'trending']);
    Route::get('/search/recommendations', [SearchController::class, 'recommendations']);

    Route::get('/chat/conversations', [ChatController::class, 'conversations']);
    Route::post('/chat/conversations', [ChatController::class, 'createConversation']);
    Route::post('/chat/groups', [ChatController::class, 'createGroup']);
    Route::get('/chat/conversations/{conversation}', [ChatController::class, 'showConversation']);
    Route::post('/chat/conversations/{conversation}/messages', [ChatController::class, 'sendMessage']);
    Route::post('/chat/conversations/{conversation}/read', [ChatController::class, 'markAsRead']);
    Route::delete('/chat/conversations/{conversation}', [ChatController::class, 'leaveConversation']);
});