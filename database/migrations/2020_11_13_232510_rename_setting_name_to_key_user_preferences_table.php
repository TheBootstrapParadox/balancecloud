<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameSettingNameToKeyUserPreferencesTable extends Migration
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
            $table->renameColumn('name','key');
            $table->primary(['user_id','key']);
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
            $table->dropForeign(['user_id']);
            $table->dropPrimary();
            $table->renameColumn('key','name');
            $table->primary(['user_id','name']);
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
}
