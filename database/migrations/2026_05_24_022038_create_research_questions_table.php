<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research_questions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_rq');
            
            // --- Kelompok Data Saat Proposal (Pre-Revisi) ---
            $table->text('pertanyaan_proposal')->nullable();
            $table->text('fenomena')->nullable();
            $table->text('produk')->nullable();
            $table->text('proses')->nullable();
            
            // --- Kelompok Data Setelah Revisi ---
            $table->text('pertanyaan_revisi')->nullable(); // Menggantikan kolom 'pertanyaan' lama
            $table->string('ipo')->nullable(); 
            $table->string('jenis_pertanyaan')->nullable(); // What / How / Why
            $table->string('metodologi')->nullable(); // Strategi Penelitian Utama
            $table->string('jenis_data')->nullable();
            $table->text('teknik_pengumpulan')->nullable();
            $table->text('teknik_analisis')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('research_questions');
    }
};