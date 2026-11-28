<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_konsultasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('konsultasi_id')
                ->constrained('konsultasis')
                ->cascadeOnDelete();

            $table->foreignId('kesimpulan_id')
                ->nullable()
                ->constrained('kesimpulans')
                ->restrictOnDelete();

            $table->decimal('nilai_cf', 5, 4)
                ->nullable();

            $table->text('rekomendasi')->nullable();

            $table->boolean('perlu_penanganan_darurat')
                ->default(false);

            $table->timestamps();

            $table->unique([
                'konsultasi_id',
                'kesimpulan_id'
            ], 'hasil_konsultasi_kesimpulan_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_konsultasis');
    }
};
