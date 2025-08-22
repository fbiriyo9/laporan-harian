<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('foto', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kegiatan_id');
            $table->string('nama_file');
            $table->string('nama_asli');
            $table->integer('progress'); // 0, 50, 100
            $table->string('path');
            $table->integer('ukuran');
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('kegiatan_id')->references('id')->on('kegiatan')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('foto');
    }
};