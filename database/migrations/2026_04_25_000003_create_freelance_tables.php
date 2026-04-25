<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->integer('delivery_days');
            $table->enum('category', ['design', 'development', 'writing', 'video', 'music', 'business', 'other'])->default('other');
            $table->enum('level', ['basic', 'standard', 'premium'])->default('basic');
            $table->enum('status', ['draft', 'active', 'paused', 'deleted'])->default('draft');
            $table->unsignedBigInteger('orders_count')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('service_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            $table->foreignId('buyer_id')->constrained('users')->onDelete('cascade');
            $table->string('requirements', 2000)->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'accepted', 'in_progress', 'delivered', 'revision', 'completed', 'cancelled', 'disputed'])->default('pending');
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('service_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('service_orders')->onDelete('cascade');
            $table->foreignId('reviewer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('reviewee_id')->constrained('users')->onDelete('cascade');
            $table->integer('rating');
            $table->text('content')->nullable();
            $table->timestamps();
            $table->unique(['order_id']);
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->decimal('budget_min', 10, 2)->nullable();
            $table->decimal('budget_max', 10, 2)->nullable();
            $table->enum('type', ['fixed', 'hourly'])->default('fixed');
            $table->enum('category', ['design', 'development', 'writing', 'video', 'music', 'business', 'other'])->default('other');
            $table->enum('experience_level', ['entry', 'intermediate', 'expert'])->default('intermediate');
            $table->enum('status', ['open', 'in_progress', 'completed', 'cancelled'])->default('open');
            $table->integer('proposals_count')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('project_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('freelancer_id')->constrained('users')->onDelete('cascade');
            $table->text('cover_letter');
            $table->decimal('bid_amount', 10, 2);
            $table->integer('delivery_days');
            $table->enum('status', ['pending', 'accepting', 'accepted', 'rejected', 'withdrawn'])->default('pending');
            $table->timestamps();
            $table->unique(['project_id', 'freelancer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_proposals');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('service_reviews');
        Schema::dropIfExists('service_orders');
        Schema::dropIfExists('services');
    }
};