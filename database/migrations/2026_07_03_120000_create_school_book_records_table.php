<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolBookRecordsTable extends Migration
{
    public function up()
    {
        Schema::create('school_book_records', function (Blueprint $table) {
            $table->id();
            $table->integer('sinf');
            $table->string('ism_familiya');
            $table->integer('kitoblar_soni')->default(1);
            $table->date('berilgan_sana');
            $table->date('qabul_sana');
            $table->text('izoh')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('school_book_records');
    }
}
