<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\IpLog;
use App\Models\IpAddress;

class CreateIpAddressesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ip_addresses', function (Blueprint $table) {
            $table->id();
            $table->ipAddress('ip');
            $table->string('hostname',128)->nullable();
            $table->timestamps();
        });

        // Get all IpLogs
        $ip_logs = IpLog::all();
        $ip_logs->each(function($log) {
            if ($log->ip) {
                $ip = IpAddress::firstOrNew([
                    'ip' => $log->ip,
                ]);
                if (!$ip->id) {
                    echo "Creating ip_addresses.ip({$ip->ip})" . PHP_EOL;
                    $ip->save();
                }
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
        Schema::dropIfExists('ip_addresses');
    }
}
