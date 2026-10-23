<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddViloyatIdToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('viloyat_id')->nullable()->after('viloyat');
            $table->foreign('viloyat_id')->references('id')->on('viloyatlar')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['viloyat_id']);
            $table->dropColumn('viloyat_id');
        });
    }
}