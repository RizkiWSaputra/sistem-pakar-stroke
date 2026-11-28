<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aturans', function (Blueprint $table) {
            $table->id();

            $table->string('kode_aturan', 10)->unique();

            $table->foreignId('kesimpulan_id')
                  ->constrained('kesimpulans')
                  ->restrictOnDelete();

            $table->enum('operator', ['AND', 'OR'])
                  ->default('AND');

            $table->text('deskripsi')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturans');
    }
};

