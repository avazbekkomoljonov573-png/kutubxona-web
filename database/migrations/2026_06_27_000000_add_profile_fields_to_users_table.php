<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('surname')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('viloyat')->nullable()->after('phone');
            $table->string('tuman')->nullable()->after('viloyat');
            $table->integer('yosh')->nullable()->after('tuman');
            $table->date('tugilgan')->nullable()->after('yosh');
            $table->string('profile_image')->nullable()->after('tugilgan');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['surname','phone','viloyat','tuman','yosh','tugilgan','profile_image']);
        });
    }
}
