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
        Schema::create('lahan_parkirs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lahan');
            $table->enum('status', ['KOSONG', 'TERISI'])->default('KOSONG');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lahan_parkirs');
    }
};
