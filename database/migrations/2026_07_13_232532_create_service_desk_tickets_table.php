<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_desk_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('ticket_number')->unique(); // e.g., TK-1043
            $table->string('title');
            $table->string('category'); // Laptop Booking, Chair Request, Whiteboard, etc.
            $table->string('priority')->default('Medium'); // Low, Medium, High
            $table->string('asset_tag')->nullable(); // e.g., LAP-998, Chair-09
            $table->text('description');
            $table->string('image_path')->nullable(); // Stores physical path of uploaded proof photo
            $table->string('status')->default('Open'); // Open, In Progress, Closed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_desk_tickets');
    }
};