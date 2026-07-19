<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_organisasi', function (Blueprint $table) {
            $table->renameColumn('nama_organisasi', 'nama_komunitas');
        });
    }

    public function down(): void
    {
        Schema::table('profil_organisasi', function (Blueprint $table) {
            $table->renameColumn('nama_komunitas', 'nama_organisasi');
        });
    }
};
