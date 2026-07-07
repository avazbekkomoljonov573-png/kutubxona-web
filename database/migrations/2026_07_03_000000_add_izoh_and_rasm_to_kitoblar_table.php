<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIzohAndRasmToKitoblarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            $table->text('izoh')->nullable()->after('bosh_nusxa');
            $table->string('rasm')->nullable()->after('izoh');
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
            $table->dropColumn(['izoh', 'rasm']);
        });
    }
}
