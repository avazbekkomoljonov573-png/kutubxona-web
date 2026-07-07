<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKitobSotuvlariTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitob_sotuvlari', function (Blueprint $table) {
            $table->id(); // Savdo raqami
            $table->unsignedBigInteger('user_id'); // Sotib olgan foydalanuvchi IDsi
            $table->unsignedBigInteger('kitob_id'); // Sotib olingan kitobning IDsi
            $table->dateTime('sotilgan_vaqt'); // Sotib olingan aniq vaqt
            $table->decimal('narxi', 10, 2); // Qanchaga sotib olinganligi (narxi)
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
        Schema::dropIfExists('kitob_sotuvlari');
    }
}