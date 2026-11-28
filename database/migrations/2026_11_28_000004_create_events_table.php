<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('organizer_name');
            $table->boolean('organizer_verified')->default(false);
            $table->string('venue_name');
            $table->string('address');
            $table->string('city')->default('Mumbai');
            $table->string('area');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->dateTime('start_datetime');
            $table->dateTime('end_datetime');
            $table->decimal('ticket_price', 8, 2)->default(0);
            $table->boolean('is_free')->default(false);
            $table->string('booking_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();
            $table->unsignedInteger('max_attendees')->nullable();
            $table->unsignedInteger('current_attendees')->default(0);
            $table->json('tags')->nullable();
            $table->string('status')->default('published'); // published, draft, cancelled, completed
            $table->boolean('is_featured')->default(false);
            $table->text('cancellation_policy')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['city', 'area']);
            $table->index('start_datetime');
            $table->index('is_featured');
            $table->index('is_free');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
