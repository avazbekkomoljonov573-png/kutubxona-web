<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateActivityLogsTable extends Migration
{
    public function up()
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('turi', 40);
            $table->string('amal', 30);
            $table->string('sarlavha');
            $table->text('tavsif')->nullable();
            $table->json('malumot')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_type', 60)->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->timestamps();

            $table->index('turi');
            $table->index('amal');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('activity_logs');
    }
}