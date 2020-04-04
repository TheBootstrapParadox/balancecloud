<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddForeignKeyCascades extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('accounts', function (Blueprint $table) {
        $table->dropForeign(['owner_id']);
        $table->dropForeign(['account_type_id']);
        $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('account_type_id')->references('id')->on('account_types');
      });

      Schema::table('transactions', function (Blueprint $table) {
        $table->dropForeign(['account_id']);
        $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
      });

      Schema::table('user_preferences', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
      });

      Schema::table('current_balances', function (Blueprint $table) {
        $table->dropForeign(['account_id']);
        $table->foreign('account_id')->references('id')->on('accounts');
      });

      Schema::table('user_profiles', function (Blueprint $table) {
        $table->unsignedBigInteger('user_id')->nullable()->change();
        $table->dropForeign(['user_id']);
        $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
      });

      Schema::table('ip_logs', function (Blueprint $table) {
        $table->unsignedBigInteger('user_id')->nullable()->change();
        $table->dropForeign(['user_id']);
        $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
      });

      Schema::table('transaction_notes', function (Blueprint $table) {
        $table->dropForeign(['transaction_id']);
        $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade');
      });

      Schema::table('transaction_repeats', function (Blueprint $table) {
        $table->dropForeign(['transaction_id']);
        $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade');
      });

      Schema::table('user_role', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropForeign(['role_id']);
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
