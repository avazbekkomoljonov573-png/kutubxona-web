<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateKitobArindasTable extends Migration
{
    public function up()
    {
        Schema::create('kitob_arindalar', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('kitob_id');
            $table->timestamp('berilgan_sana')->nullable();
            $table->timestamp('qaytarilgan_sana')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('kitob_id')->references('id')->on('kitoblar')->onDelete('cascade'); // to'g'irlandi
            $table->index(['user_id', 'kitob_id', 'qaytarilgan_sana']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('kitob_arindalar');
    }
}