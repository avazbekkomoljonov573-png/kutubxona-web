<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSozlamalarTable extends Migration
{
    public function up()
    {
        Schema::create('sozlamalar', function (Blueprint $table) {
            $table->id();
            $table->string('kutubxona_nomi')->nullable();
            $table->string('kutubxona_manzil')->nullable();
            $table->decimal('kutubxona_lat', 10, 7)->nullable();
            $table->decimal('kutubxona_lng', 10, 7)->nullable();
            $table->string('kutubxona_rasmi')->nullable();
            $table->string('maktab_nomi')->nullable();
            $table->string('maktab_manzil')->nullable();
            $table->decimal('maktab_lat', 10, 7)->nullable();
            $table->decimal('maktab_lng', 10, 7)->nullable();
            $table->string('maktab_rasmi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sozlamalar');
    }
}