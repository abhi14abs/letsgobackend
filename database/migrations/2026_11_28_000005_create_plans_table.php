<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('host_id')->constrained('users')->cascadeOnDelete();
            $table->date('date');
            $table->string('start_time');
            $table->string('end_time')->nullable();
            $table->string('venue_name');
            $table->string('address');
            $table->string('city')->default('Mumbai');
            $table->string('area');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('estimated_budget', 8, 2)->default(0);
            $table->unsignedInteger('min_participants')->default(2);
            $table->unsignedInteger('max_participants')->default(10);
            $table->unsignedInteger('current_participants')->default(1);
            $table->boolean('is_public')->default(true);
            $table->boolean('requires_approval')->default(true);
            $table->string('status')->default('active'); // active, full, completed, cancelled
            $table->text('safety_notes')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('tags')->nullable();
            $table->json('itinerary')->nullable(); // structured timeline: [{time, activity, location, cost}]
            $table->timestamps();

            $table->index(['city', 'area']);
            $table->index(['date', 'status']);
            $table->index('is_public');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
