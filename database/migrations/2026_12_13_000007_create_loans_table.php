<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('operator_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->enum('status', ['solicitado', 'aprobado', 'entregado', 'devuelto', 'cancelado'])
                ->default('solicitado');
            $table->date('start_date');
            $table->date('end_date');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE loans ADD CONSTRAINT chk_loans_dates CHECK (end_date >= start_date)');
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
