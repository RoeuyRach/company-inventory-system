<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_category_id')->constrained()->onDelete('cascade');
            $table->foreignId('center_id')->nullable()->constrained()->onDelete('set null');
            
            $table->string('item_name');       // e.g., "Blue Ballpoint Pen", "Maths Workbook Grade A"
            $table->string('sku_or_tag')->nullable()->unique(); // Tag number if it's a laptop/tablet; otherwise barcode or SKU
            
            $table->string('condition')->default('New'); // New, Grade A, Good, Broken
            $table->string('status')->default('in_stock'); // in_stock, in_use_students, in_use_teachers, repair
            $table->integer('quantity')->default(1);     // 1 for laptops; variable quantity (e.g., 50, 100) for pens/books
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_stocks');
    }
};