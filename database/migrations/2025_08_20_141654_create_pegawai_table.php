<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nip')->unique();
            $table->unsignedBigInteger('lokasi_id');
            $table->unsignedBigInteger('jabatan_id');
            $table->string('email')->nullable();
            $table->string('telepon')->nullable();
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('lokasi_id')->references('id')->on('lokasi')->onDelete('cascade');
            $table->foreign('jabatan_id')->references('id')->on('jabatan')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pegawai');
    }
};