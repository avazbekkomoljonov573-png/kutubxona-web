<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFanTaqsimotlariTable extends Migration
{
    /**
     * Har safar bitta sinfga (masalan 11-A) guruh bo'lib kitob berilganda,
     * shu sinfning har bir fani bo'yicha necha nusxa berilgani shu yerga
     * yoziladi. Shu orqali fan_fondlari jadvalidagi "qoldiq" hisoblanadi:
     * qoldiq = umumiy_soni - SUM(berilgan_soni)
     */
    public function up()
    {
        Schema::create('fan_taqsimotlari', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('sinf');
            $table->string('sinf_harfi')->nullable();      // Masalan: A, B, D
            $table->string('fan_nomi');
            $table->unsignedInteger('berilgan_soni');       // shu guruhga haqiqatda berilgan soni
            $table->unsignedInteger('oquvchilar_soni');      // shu guruhdagi jami o'quvchilar soni
            $table->date('sana')->nullable();
            $table->timestamps();

            $table->index(['sinf', 'fan_nomi']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fan_taqsimotlari');
    }
}