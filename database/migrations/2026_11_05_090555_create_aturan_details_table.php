<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturan_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('aturan_id')
                ->constrained('aturans')
                ->cascadeOnDelete();

            $table->foreignId('gejala_id')
                ->constrained('gejalas')
                ->restrictOnDelete();

            $table->decimal('cf_pakar', 5, 4);

            $table->timestamps();

            $table->unique(['aturan_id', 'gejala_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_details');
    }
};
