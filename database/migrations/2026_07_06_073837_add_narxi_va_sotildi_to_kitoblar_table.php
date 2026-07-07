<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNarxiVaSotildiToKitoblarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            if (!Schema::hasColumn('kitoblar', 'narxi')) {
                $table->decimal('narxi', 12, 2)->default(0)->after('izoh');
            }
            if (!Schema::hasColumn('kitoblar', 'sotildi')) {
                $table->boolean('sotildi')->default(false)->after('sotuvda');
            }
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
            $table->dropColumn(['narxi', 'sotildi']);
        });
    }
}