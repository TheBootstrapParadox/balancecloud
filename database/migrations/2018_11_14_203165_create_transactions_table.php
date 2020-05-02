<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id');
            $table->uuid('account_id');
            $table->enum('type',['deposit','withdrawal']);
            $table->dateTime('transaction_date')->useCurrent();
            $table->string('name',128);
            $table->double('amount',9,2); // $6,848,718.04
            $table->boolean('cleared');
            $table->timestamps();
            $table->softDeletes();

            $table->primary('id');
            $table->foreign('account_id')->references('id')->on('accounts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
