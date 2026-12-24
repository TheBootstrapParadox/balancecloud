<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DashboardClientSeeder extends Seeder
{
    public function run()
    {
        DB::table('oauth_clients')->insert([
            'name' => 'Dashboard Client',
            'secret' => Hash::make('JGg8qMDIGSCMjwIAmUVH03BPLbmokfTzXZBLlobx'),
            'redirect' => 'https://balancecloud.app/dashboard/',
            'personal_access_client' => false,
            'password_client' => true,
            'revoked' => false
        ]);
    }
}
