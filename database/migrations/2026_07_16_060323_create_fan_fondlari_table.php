<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFanFondlariTable extends Migration
{
    /**
     * Davlat tomonidan har bir sinfga qaysi fandan qancha kitob
     * kelganini saqlaydigan jadval. Masalan: 11-sinf, Matematika, 150 dona.
     */
    public function up()
    {
        Schema::create('fan_fondlari', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('sinf');       // 1 dan 11 gacha
            $table->string('fan_nomi');                 // Masalan: Matematika, Biologiya
            $table->unsignedInteger('umumiy_soni');     // Davlat tomonidan kelgan jami soni
            $table->timestamps();

            $table->index(['sinf', 'fan_nomi']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('fan_fondlari');
    }
}