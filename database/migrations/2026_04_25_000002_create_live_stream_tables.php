<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_streams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('description', 1000)->nullable();
            $table->string('stream_key')->unique();
            $table->enum('status', ['pending', 'live', 'ended', 'blocked'])->default('pending');
            $table->integer('viewer_count')->default(0);
            $table->unsignedBigInteger('likes_count')->default(0);
            $table->unsignedBigInteger('gift_value')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('live_stream_viewers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('live_stream_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->unique(['user_id', 'live_stream_id']);
        });

        Schema::create('live_stream_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('live_stream_id')->constrained()->onDelete('cascade');
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('live_stream_gifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('live_stream_id')->constrained()->onDelete('cascade');
            $table->string('gift_type');
            $table->integer('quantity')->default(1);
            $table->integer('value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_stream_gifts');
        Schema::dropIfExists('live_stream_messages');
        Schema::dropIfExists('live_stream_viewers');
        Schema::dropIfExists('live_streams');
    }
};