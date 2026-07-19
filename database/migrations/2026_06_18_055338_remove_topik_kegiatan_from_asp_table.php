<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::table('asp', function (Blueprint $table) {
        // Cek dulu sebelum drop
        if (Schema::hasColumn('asp', 'topik_kegiatan')) {
            $table->dropColumn('topik_kegiatan');
        }
    });
}

    public function down(): void
    {
        Schema::table('asp', function (Blueprint $table) {
            $table->string('topik_kegiatan')->nullable();
        });
    }
};
