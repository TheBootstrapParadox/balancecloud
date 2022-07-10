<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\IpAddress;
use App\Models\IpLog;

class AddIpAddressToIpLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ip_logs', function (Blueprint $table) {
            $table->id('id')->first();
            $table->foreignId('ip_id')
                ->after('id')
                ->nullable()
                ->constrained('ip_addresses')
                ->onDelete('cascade');
        });

        IpLog::all()->each(function($log) {
            if ($log->ip) {
                $ip_address = IpAddress::firstOrCreate([
                    'ip' => $log->ip
                ]);
                $log->ip_id = $ip_address->id;
                echo "Migrating {$log->ip} to ip_addresses.id({$ip_address->ip})" . PHP_EOL;
                $log->save();
            }
        });

        Schema::table('ip_logs', function (Blueprint $table) {
            $table->dropColumn('ip');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ip_logs', function (Blueprint $table) {
            $table->ipAddress('ip')->first()->nullable();
        });
        IpLog::with('ipAddress')->get()->each(function($log) {
            if ($log->ipAddress) {
                $log->ip = $log->ipAddress->ip;
                echo "Migrating {$log->ipAddress->ip} down to Log for {$log->path}" . PHP_EOL;
                $log->save();
            }
        });

        Schema::table('ip_logs', function (Blueprint $table) {
            $table->dropForeign(['ip_id']);
            $table->dropColumn('ip_id');
            $table->dropColumn('id');
        });
    }
}
