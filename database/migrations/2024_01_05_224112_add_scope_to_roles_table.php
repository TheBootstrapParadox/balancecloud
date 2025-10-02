<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->text('allowed_scope')->after('name')->nullable();
        });

        Role::where('name', 'early_adopter')
            ->update(['allowed_scope' => 'me']);
        Role::where('name', 'user')
            ->update(['allowed_scope' => 'me']);
        Role::where('name', 'editor')
            ->update(['allowed_scope' => 'me,dashboard,whats_new,contact_us']);
        Role::where('name', 'admin')
            ->update(['allowed_scope' => 'me,dashboard,accounts,transactions,users,whats_new,contact_us']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->dropColumn('allowed_scope');
        });
    }
};
