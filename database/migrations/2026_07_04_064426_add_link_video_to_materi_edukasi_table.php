<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materi_edukasi', function (Blueprint $table) {
            $table->string('link_video')->nullable()->after('file_materi');
        });

        DB::statement("ALTER TABLE materi_edukasi MODIFY status ENUM('published', 'draft') DEFAULT 'draft'");
        DB::statement("UPDATE materi_edukasi SET status = 'published' WHERE status = 'aktif'");
    }

    public function down(): void
    {
        Schema::table('materi_edukasi', function (Blueprint $table) {
            $table->dropColumn('link_video');
        });

        DB::statement("ALTER TABLE materi_edukasi MODIFY status ENUM('aktif', 'draft') DEFAULT 'draft'");
    }
};
