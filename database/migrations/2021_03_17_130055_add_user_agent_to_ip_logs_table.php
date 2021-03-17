<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserAgentToIpLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ip_logs', function (Blueprint $table) {
          $table->string('referer')->nullable()->after('ip');
          $table->unsignedBigInteger('user_agent_id')->nullable()->after('ip');
          $table->foreign('user_agent_id')->references('id')->on('user_agents')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ip_logs', function (Blueprint $table) {
          $table->dropForeign('ip_logs_user_agent_id_foreign');
          $table->dropColumn('referer');
          $table->dropColumn('user_agent_id');
        });
    }
}
