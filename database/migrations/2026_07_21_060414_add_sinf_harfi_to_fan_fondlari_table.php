<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSinfHarfiToFanFondlariTable extends Migration
{
    public function up()
    {
        Schema::table('fan_fondlari', function (Blueprint $table) {
            $table->string('sinf_harfi', 5)->nullable()->after('sinf');
        });
    }

    public function down()
    {
        Schema::table('fan_fondlari', function (Blueprint $table) {
            $table->dropColumn('sinf_harfi');
        });
    }
}