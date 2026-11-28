<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('konsultasi_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('konsultasi_id')
                ->constrained('konsultasis')
                ->cascadeOnDelete();

            $table->foreignId('gejala_id')
                ->constrained('gejalas')
                ->restrictOnDelete();

            $table->boolean('jawaban')->nullable();

            $table->decimal('cf_user', 5, 4)
                ->nullable();

            $table->timestamps();

            $table->unique([
                'konsultasi_id',
                'gejala_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konsultasi_details');
    }
};
