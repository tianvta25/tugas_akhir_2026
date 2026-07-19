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
        Schema::create('event_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');

            $table->string('nama_lengkap');

            $table->enum('penilaian_keseluruhan', [
                'Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'
            ]);

            $table->unsignedTinyInteger('rating_materi_mudah_dipahami');   // 1-5
            $table->unsignedTinyInteger('rating_narasumber_menguasai');    // 1-5
            $table->unsignedTinyInteger('rating_panitia_pelayanan');       // 1-5
            $table->unsignedTinyInteger('rating_manfaat_kegiatan');        // 1-5

            $table->enum('ikut_kegiatan_selanjutnya', ['YA', 'Mungkin', 'Tidak']);

            $table->text('manfaat_diperoleh');
            $table->text('saran');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_evaluations');
    }
};
