<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSotilganSanaToKitobsTable extends Migration
{
    public function up()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            $table->timestamp('sotilgan_sana')->nullable()->after('sotildi');
        });
    }

    public function down()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            $table->dropColumn('sotilgan_sana');
        });
    }
}