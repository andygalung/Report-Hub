<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keterangan_pks', function (Blueprint $table) {
            $table->id();
            $table->string('pks_nama')->comment('Nama PKS');
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->unique(['pks_nama', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keterangan_pks');
    }
};
