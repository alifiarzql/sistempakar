<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rule_id')->constrained('rules')->cascadeOnDelete();

            // Referensi pilihan jawaban user (kode jawaban seperti P1A)
            $table->foreignId('pilihan_jawaban_id')->constrained('pilihan_jawabans')->cascadeOnDelete();

            $table->unsignedInteger('urutan')->default(0);
            $table->unique(['rule_id', 'pilihan_jawaban_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_conditions');
    }
};

