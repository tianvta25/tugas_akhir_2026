<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_organisasis', function (Blueprint $table) {
            $table->string('hero_title')->nullable();
            $table->string('hero_highlight')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->string('hero_gambar')->nullable();

            $table->string('asp_judul')->nullable();
            $table->text('asp_deskripsi')->nullable();
            $table->string('asp_gambar')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profil_organisasis', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title', 'hero_highlight', 'hero_subtitle', 'hero_gambar',
                'asp_judul', 'asp_deskripsi', 'asp_gambar',
            ]);
        });
    }
};
