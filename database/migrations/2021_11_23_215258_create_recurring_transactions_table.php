<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecurringTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('recurring_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 128);
            $table->text('description');
            $table->unsignedTinyInteger('frequency');
            $table->enum('iterator', [
              'hourly',
              'daily',
              'weekly',
              'monthly',
              'yearly',
            ]);
            $table->decimal('create_prior_to_iterator', 7, 2)->unsigned();
            $table->uuid('account_id');
            $table->uuid('transaction_name_id');
            $table->enum('type', ['deposit', 'withdrawal']);
            $table->double('amount',9,2);
            $table->boolean('cleared');
            $table->timestamp('start')->useCurrent();
            $table->timestamp('end')->nullable();
            $table->timestamp('last_run')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('transaction_name_id')->references('id')->on('transaction_names');
            $table->foreign('account_id')->references('id')->on('accounts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('recurring_transactions');
    }
}
