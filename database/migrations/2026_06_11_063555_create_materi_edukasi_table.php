<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('materi_edukasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi')->nullable();
            $table->longText('konten')->nullable();
            $table->string('kategori'); // satwa_liar, habitat, konservasi, lingkungan
            $table->string('tingkat'); // sd, smp, sma, umum
            $table->string('thumbnail')->nullable();
            $table->string('file_materi')->nullable(); // PDF/PPT
            $table->enum('status', ['aktif', 'draft'])->default('draft');
            $table->integer('views')->default(0);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('materi_edukasi');
    }
};
