<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBatchKeyToFanTaqsimotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fan_taqsimotlari', function (Blueprint $table) {
            $table->string('batch_key')->nullable()->after('sana')->index();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fan_taqsimotlari', function (Blueprint $table) {
            $table->dropColumn('batch_key');
        });
    }
}