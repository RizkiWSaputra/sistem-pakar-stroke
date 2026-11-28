<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kesimpulans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kesimpulan', 10)->unique();
            $table->string('nama_kesimpulan');
            $table->text('deskripsi')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesimpulans');
    }
};