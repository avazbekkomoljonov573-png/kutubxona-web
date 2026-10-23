<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQaytarishMuddatiToKitobArindalarTable extends Migration
{
    public function up()
    {
        Schema::table('kitob_arindalar', function (Blueprint $table) {
            $table->date('qaytarish_muddati')->nullable()->after('berilgan_sana');
        });
    }

    public function down()
    {
        Schema::table('kitob_arindalar', function (Blueprint $table) {
            $table->dropColumn('qaytarish_muddati');
        });
    }
}