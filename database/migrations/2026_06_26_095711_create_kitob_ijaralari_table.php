<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKitobIjaralariTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitob_ijaralari', function (Blueprint $table) {
            $table->id(); // Amaliyot raqami
            $table->unsignedBigInteger('user_id'); // Kitobni olgan foydalanuvchi IDsi
            $table->unsignedBigInteger('kitob_id'); // Olingan kitobning IDsi
            $table->dateTime('olingan_vaqt'); // Kitob olingan aniq sana va soat
            $table->dateTime('qaytarish_vaqti'); // Qachon qaytarishi kerak bo'lgan muddat
            $table->dateTime('haqiqiy_qaytarilgan_vaqt')->nullable(); // Kitob qaytib kelgan vaqt (qaytmagan bo'lsa bo'sh turadi)
            $table->string('status')->default('ijarada'); // ijarada, qaytarildi, kechikdi
            $table->timestamps();

            // Jadvallarni o'zaro bog'lash (Foreign Keys)
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('kitob_id')->references('id')->on('kitoblar')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kitob_ijaralari');
    }
}