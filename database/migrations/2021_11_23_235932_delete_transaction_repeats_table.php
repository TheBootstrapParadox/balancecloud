<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteTransactionRepeatsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::dropIfExists('transaction_repeats');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('transaction_repeats', function (Blueprint $table) {
          $table->uuid('id');
          $table->uuid('transaction_id');
          $table->text('instructions');
          $table->timestamps();
          $table->softDeletes();

          $table->primary('id');
          $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('cascade');
      });
    }
}
