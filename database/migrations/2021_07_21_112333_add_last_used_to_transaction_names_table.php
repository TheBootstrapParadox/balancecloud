<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\TransactionName;

class AddLastUsedToTransactionNamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transaction_names', function (Blueprint $table) {
            $table->timestamp('touched_at')->after('updated_at')->useCurrent();
        });

        TransactionName::all()->each(function($item) {
            $item->touched_at = $item->updated_at;
            $item->save();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // It's the best we can do. 🤷🏼‍♂️
        TransactionName::all()->each(function($item) {
            $item->updated_at = $item->touched_at;
            $item->save();
        });

        Schema::table('transaction_names', function (Blueprint $table) {
            $table->dropColumn('touched_at');
        });
    }
}
