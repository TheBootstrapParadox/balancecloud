<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCurrentBalancesTableBalanceColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('current_balances', function (Blueprint $table) {
            $table->dropUnique('current_balances_amount_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('current_balances', function (Blueprint $table) {
            $table->decimal('amount',9,2)->unique()->change();
        });
    }
}
