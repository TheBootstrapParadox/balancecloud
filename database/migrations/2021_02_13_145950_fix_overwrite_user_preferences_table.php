<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixOverwriteUserPreferencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_preferences', function (Blueprint $table) {
          $table->dropForeign(['user_id']);
          $table->dropPrimary();
        });
        Schema::table('user_preferences', function (Blueprint $table) {
          $table->bigIncrements('id')->first();
          $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_preferences', function (Blueprint $table) {
          $table->dropColumn('id');
        });
        Schema::table('user_preferences', function (Blueprint $table) {
          $table->dropForeign(['user_id']);
          $table->primary(['user_id','key']);
          $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
}
