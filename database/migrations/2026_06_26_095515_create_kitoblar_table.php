<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKitoblarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kitoblar', function (Blueprint $table) {
            $table->id(); // Kitobning unikal raqami
            $table->string('nomi'); // Kitob nomi
            $table->string('muallif'); // Kitob muallifi
            $table->string('turi'); // darslik, badiiy, elektron
            $table->boolean('sotuvda')->default(false); // Sotiladimi? (true/false)
            $table->decimal('narxi', 10, 2)->nullable(); // Agar sotilsa narxi, pullik bo'lmasa bo'sh (null) qolishi mumkin
            $table->integer('umumiy_nusxa')->default(1); // Kutubxonadagi jami nusxasi
            $table->integer('bosh_nusxa')->default(1); // Hozir javonda turgan bo'sh nusxasi
            $table->timestamps(); // olingan_vaqt va yangilangan_vaqt (created_at, updated_at)
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kitoblar');
    }
}