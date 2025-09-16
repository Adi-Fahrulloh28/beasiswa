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
        Schema::create('sosial_ekonomi', function (Blueprint $table) {
            $table->id('id_sosial_ekonomi')->primary();
            $table->string('nisn',20)->unique();
            $table->string('jml_penghasilan', 10);
            $table->string('slip_gaji', 225);
            $table->string('tanggungan', 10);
            $table->string('fc_kk', 225);
            $table->enum('tempat_tinggal',['milik','kontrak','numpang']);
            $table->string('rumah', 225);
            $table->enum('aset', ['motor','mobil','emas','tanah','sepeda','tidak_ada']);
            $table->string('pkh', 225)->nullable();
            $table->string('dtks', 225)->nullable();
            $table->string('sktm', 225)->nullable();

            $table->foreign('nisn')->references('nisn')->on('siswa')->onDelete('cascade')->onUpdate('cascade');
            $table->index('nisn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sosial_ekonomi');
    }
};
