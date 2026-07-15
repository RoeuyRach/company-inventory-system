<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('laptop_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('maintenance_date');

            $table->string('issue');

            $table->string('action_taken')->nullable();

            $table->decimal('cost', 10, 2)->default(0);

            $table->string('technician')->nullable();

            $table->string('status')->default('Pending');

            $table->text('remark')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};