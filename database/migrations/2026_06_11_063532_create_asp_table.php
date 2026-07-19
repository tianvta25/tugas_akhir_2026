<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('asp', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah');
            $table->string('topik_kegiatan');
            $table->date('tanggal_kegiatan');
            $table->integer('jumlah_peserta')->default(0);
            $table->text('deskripsi')->nullable();
            $table->string('dokumentasi')->nullable(); // path foto/file
            $table->enum('status', ['dijadwalkan', 'selesai', 'dibatalkan'])
                  ->default('dijadwalkan');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('asp');
    }
};
