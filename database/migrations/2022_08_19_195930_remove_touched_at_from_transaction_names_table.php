<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\TransactionName;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('transaction_names', function (Blueprint $table) {
            TransactionName::all()->each(function($item) {
                $item->updated_at = $item->touched_at;
                $item->save();
            });
            $table->dropColumn('touched_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transaction_names', function (Blueprint $table) {
            $table->timestamp('touched_at')->after('updated_at')->useCurrent();
            TransactionName::all()->each(function($item) {
                $item->touched_at = $item->updated_at;
                $item->save();
            });
        });
    }
};
