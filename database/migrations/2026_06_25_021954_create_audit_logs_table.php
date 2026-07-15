<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('module');       // Laptops, Inventory, Maintenance
            $table->string('action');       // CREATE, UPDATE, DELETE
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); 
            $table->text('details');        // Log message
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};