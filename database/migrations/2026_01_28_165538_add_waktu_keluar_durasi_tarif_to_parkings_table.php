<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('parkings', function (Blueprint $table) {
            $table->dateTime('waktu_keluar')->nullable()->after('waktu_masuk');
            $table->integer('durasi_menit')->nullable()->after('waktu_keluar');
            $table->integer('tarif')->nullable()->after('durasi_menit');
        });
    }

    public function down()
    {
        Schema::table('parkings', function (Blueprint $table) {
            $table->dropColumn(['waktu_keluar', 'durasi_menit', 'tarif']);
        });
    }
};
