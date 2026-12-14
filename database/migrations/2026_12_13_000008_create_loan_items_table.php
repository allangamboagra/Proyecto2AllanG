<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_items', function (Blueprint $table) {
            $table->foreignId('loan_id')
                ->constrained('loans')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->foreignId('equipment_id')
                ->constrained('equipment')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->date('return_date')->nullable();
            $table->primary(['loan_id', 'equipment_id']);
            $table->index('equipment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_items');
    }
};
