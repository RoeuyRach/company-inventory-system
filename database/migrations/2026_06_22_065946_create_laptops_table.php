<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('laptops', function (Blueprint $table) {
        $table->id();
        $table->string('tag_number')->unique();
        
      
        $table->unsignedBigInteger('center_id')->nullable(); 
        
        $table->string('brand')->default('Generic');
        $table->string('model')->nullable();
        $table->string('condition')->default('Good');
        $table->string('status')->default('Storage - CTEP');
        $table->string('rlc')->nullable();
        $table->text('remark')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laptops');
    }
};