<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Role;

class UpdateRolesTableEarlyAdopter extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('roles', function (Blueprint $table) {
          $table->boolean('isActive')->default(true)->after('name');
          Role::create(
            [
              'name' => 'early_adopter'
            ]
          );
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('isActive');
            Role::where('name','early_adopter')->delete();
        });
    }
}
