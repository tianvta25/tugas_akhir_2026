<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('nama_album');
            $table->text('deskripsi')->nullable();
            $table->string('kategori'); // kegiatan_asp, konservasi, acara
            $table->string('foto'); // path file foto
            $table->string('thumbnail')->nullable();
            $table->boolean('is_cover')->default(false); // foto cover album
            $table->date('tanggal_kegiatan')->nullable();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('galeri');
    }
};
