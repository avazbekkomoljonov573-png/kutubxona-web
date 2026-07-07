<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReytingAndFaylToKitoblarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kitoblar', function (Blueprint $table) {
            if (!Schema::hasColumn('kitoblar', 'reyting')) {
                $table->tinyInteger('reyting')->nullable()->after('sotuvda');
            }

            if (!Schema::hasColumn('kitoblar', 'fayl')) {
                $table->string('fayl')->nullable()->after('rasm');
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
            if (Schema::hasColumn('kitoblar', 'reyting')) {
                $table->dropColumn('reyting');
            }

            if (Schema::hasColumn('kitoblar', 'fayl')) {
                $table->dropColumn('fayl');
            }
        });
    }
}
