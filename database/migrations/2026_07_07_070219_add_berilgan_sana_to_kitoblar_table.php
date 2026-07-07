<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBerilganSanaToKitoblarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            $table->timestamp('berilgan_sana')->nullable()->after('sotuvda');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            $table->dropColumn('berilgan_sana');
        });
    }
}