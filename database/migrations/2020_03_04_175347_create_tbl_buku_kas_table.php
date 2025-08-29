<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblBukuKasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_buku_kas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('masuk');
            $table->integer('keluar');
            $table->text('keterangan');
            $table->unsignedBigInteger('kode_user');
            $table->foreign('kode_user')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_buku_kas');
    }
}
