<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

use App\Models\AccountType;

class CreateAccountTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_types', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name',64);
            $table->timestamps();
            $table->softDeletes();
        });

        AccountType::firstOrCreate(['name' => 'Default']);
        AccountType::firstOrCreate(['name' => 'Savings']);
        AccountType::firstOrCreate(['name' => 'Checking']);
        AccountType::firstOrCreate(['name' => 'Credit']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('account_types');
    }
}
