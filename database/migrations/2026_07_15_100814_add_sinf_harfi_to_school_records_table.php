<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSinfHarfiToSchoolRecordsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('school_book_records', function (Blueprint $table) {
            $table->string('sinf_harfi', 5)->nullable()->after('sinf');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('school_book_records', function (Blueprint $table) {
            $table->dropColumn('sinf_harfi');
        });
    }
}