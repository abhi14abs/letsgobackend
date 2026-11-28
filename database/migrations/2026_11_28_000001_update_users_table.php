<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->unique()->after('name');
            $table->string('avatar_url')->nullable()->after('email');
            $table->text('bio')->nullable()->after('avatar_url');
            $table->string('city')->default('Mumbai')->after('bio');
            $table->string('budget_preference')->default('flexible')->after('city'); // budget-friendly, moderate, premium, flexible
            $table->string('role')->default('user')->after('budget_preference'); // user, admin, moderator
            $table->boolean('is_verified')->default(false)->after('role');
            $table->boolean('is_suspended')->default(false)->after('is_verified');
            $table->json('interests')->nullable()->after('is_suspended');
            $table->json('preferences')->nullable()->after('interests');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'avatar_url',
                'bio',
                'city',
                'budget_preference',
                'role',
                'is_verified',
                'is_suspended',
                'interests',
                'preferences',
            ]);
        });
    }
};
