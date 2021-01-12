<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsernameToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 64)->after('email')->nullable()->unique();
            $table->dropColumn('email_verified_at');
        });

        App\Models\User::all()->each(function($user) {
          if (!$user->username) {
            $user->username = $user->email;
            $user->save();
          }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_username_unique');
            $table->dropColumn('username');
            $table->timestamp('email_verified_at')->nullable()->after('email');
        });
    }
}
