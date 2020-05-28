<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAccountTypeWithdrawDepositNames extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_types', function (Blueprint $table) {
            $table->boolean('deposit_default')->after('name')->default(false);
            $table->string('deposit_name',24)->after('name')->default('');
            $table->string('withdrawal_name',24)->after('name')->default('');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_types', function (Blueprint $table) {
            $tabble->dropColumn('deposit_name');
            $tabble->dropColumn('withdrawal_name');
            $tabble->dropColumn('deposit_default');
        });
    }
}
