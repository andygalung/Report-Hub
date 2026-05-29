<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sheet_cache', function (Blueprint $table) {
            $table->id();
            $table->string('sheet_id');
            $table->string('gid');
            $table->string('sheet_name')->nullable()->comment('Nama tab sheet');
            $table->longText('data_json')->comment('Data CSV yang sudah di-parse ke JSON');
            $table->timestamp('synced_at');
            $table->timestamps();

            $table->index(['sheet_id', 'gid']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sheet_cache');
    }
};
