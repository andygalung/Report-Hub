<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_sheets', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->comment('Nama laporan, misal: Laporan Harian PKS');
            $table->string('kode')->unique()->comment('Kode unik, misal: laporan-harian-pks');
            $table->string('sheet_id')->comment('Google Sheets ID');
            $table->string('sheet_produksi_gid')->nullable()->comment('GID sheet produksi');
            $table->string('sheet_distribusi_gid')->nullable()->comment('GID sheet distribusi');
            $table->string('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_sheets');
    }
};
