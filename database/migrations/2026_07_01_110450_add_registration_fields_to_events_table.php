<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->unsignedInteger('kuota')->nullable()->after('kategori');
            $table->dateTime('batas_daftar')->nullable()->after('kuota');
            $table->string('link_feedback')->nullable()->after('batas_daftar');
            $table->boolean('buka_pendaftaran')->default(false)->after('link_feedback');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['kuota', 'batas_daftar', 'link_feedback', 'buka_pendaftaran']);
        });
    }
};
