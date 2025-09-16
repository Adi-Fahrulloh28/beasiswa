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
        Schema::create('fuzzy_mamdani', function (Blueprint $table) {
            $table->id('id_fuzzy')->primary();
            $table->unsignedBigInteger('id_sosial_ekonomi');
            $table->double('nilai_penghasilan');
            $table->double('nilai_tanggungan');
            $table->double('nilai_tempat_tinggal');
            $table->double('nilai_aset');
            $table->double('nilai_prioritas');
            $table->double('hasil_fuzzy');
            $table->enum('status',['layak','tidak_layak']);
            $table->date('tgl_proses');

            $table->foreign('id_sosial_ekonomi')->references('id_sosial_ekonomi')->on('sosial_ekonomi')->onDelete('cascade')->onUpdate('cascade');
            $table->index('id_sosial_ekonomi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuzzy_mamdani');
    }
};
