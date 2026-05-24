<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('progress_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_question_id')->constrained()->onDelete('cascade');
            
            $table->string('tahap')->nullable();
            $table->integer('persentase')->default(0); // Menampung angka 0, 25, 50, dst
            $table->string('status')->default('Belum Mulai');
            $table->text('luaran')->nullable(); 
            $table->text('penulisan_laporan')->nullable(); 
            $table->text('kendala')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('progress_logs');
    }
};