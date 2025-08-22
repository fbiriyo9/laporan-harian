<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('laporan_id');
            $table->date('tanggal_kegiatan');
            $table->text('deskripsi');
            $table->integer('urutan')->default(1);
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('laporan_id')->references('id')->on('laporan')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kegiatan');
    }
};