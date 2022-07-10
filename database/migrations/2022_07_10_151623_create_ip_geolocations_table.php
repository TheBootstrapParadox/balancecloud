<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIpGeolocationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ip_geolocations', function (Blueprint $table) {
            $table->id();
            $table->string('zip', 10);
            $table->string('city', 64);
            $table->string('state', 2);
            $table->string('country', 2);
            $table->unsignedBigInteger('geoname_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ip_geolocations');
    }
}
