<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_prestasi');
            $table->string('penyelenggara');
            $table->enum('tingkat', [
                'lembaga', 'kabupaten',
                'provinsi', 'nasional', 'internasional'
            ]);
            $table->string('peringkat'); // "Juara 1", "Terbaik", dst
            $table->year('tahun');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('prestasi');
    }
};
