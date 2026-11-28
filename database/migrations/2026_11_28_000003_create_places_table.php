<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('subcategory')->nullable();
            $table->string('city')->default('Mumbai');
            $table->string('area');
            $table->string('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();
            $table->decimal('estimated_cost', 8, 2)->default(0);
            $table->unsignedTinyInteger('price_range')->default(2); // 1: Free/Cheap, 2: Moderate, 3: High, 4: Luxury
            $table->decimal('rating', 3, 2)->default(4.5);
            $table->unsignedInteger('review_count')->default(0);
            $table->json('opening_hours')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->json('tags')->nullable();
            $table->json('facilities')->nullable();
            $table->string('best_time_to_visit')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['city', 'area']);
            $table->index('is_featured');
            $table->index('rating');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
