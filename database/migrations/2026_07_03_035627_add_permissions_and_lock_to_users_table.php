<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Adds a nullable text/json column defaulting to an empty array
            $table->text('permissions')->nullable()->after('role');
            // Adds a boolean toggle for locking accounts, defaulting to active (0)
            $table->boolean('is_locked')->default(false)->after('permissions');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['permissions', 'is_locked']);
        });
    }
};