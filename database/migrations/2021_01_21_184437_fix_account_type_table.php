<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AccountType;

class FixAccountTypeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        AccountType::where('name','Credit')->delete();
        //   ->update([
        //     'deposit_name' => 'Payment',
        //     'withdrawal_name' => 'Purchase',
        //   ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        AccountType::withTrashed()->where('name','Credit')->restore();
        // AccountType::where('name','Credit')
        //   ->update([
        //     'withdrawal_name' => 'Payment',
        //     'deposit_name' => 'Purchase',
        //   ]);
    }
}
