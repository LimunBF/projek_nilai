<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke murid
            $table->foreignId('student_id')->constrained('students');
            
            // Relasi ke tugas
            $table->foreignId('assignment_id')->constrained('assignments');
            
            // Nilai (bisa koma, misal 85.50), boleh null jika belum dinilai
            $table->decimal('score', 5, 2)->nullable();
            
            // Kolom untuk menyimpan ID file GDrive
            $table->string('google_drive_file_id')->nullable();
            
            $table->timestamps();

            // Kunci unik: 1 murid hanya bisa punya 1 data untuk 1 tugas
            $table->unique(['student_id', 'assignment_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};