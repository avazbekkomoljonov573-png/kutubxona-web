<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViloyatlarTable extends Migration
{
    public function up()
    {
        Schema::create('viloyatlar', function (Blueprint $table) {
            $table->id();
            $table->string('nomi');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('viloyatlar');
    }
}