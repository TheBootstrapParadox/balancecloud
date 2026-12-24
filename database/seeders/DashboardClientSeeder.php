<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DashboardClientSeeder extends Seeder
{
    public function run()
    {
        // BAL-41: the dashboard client is public (no secret). It may take only the dashboard
        // scope, and the admin API still requires the admin role.
        DB::table('oauth_clients')->insert([
            'name' => 'Dashboard Client',
            'secret' => null,
            'redirect' => 'https://balancecloud.app/dashboard/',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false,
            'allowed_scopes' => json_encode(['dashboard']),
        ]);
    }
}
