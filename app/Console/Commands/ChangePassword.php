<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ChangePassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "password:change {email : User EMAIL is expected} {password : New Password}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Changes a user's password";

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $user = User::where('email',$this->argument('email'))->first();
        if ($user) {
            $this->info($user->email);
            if ($this->confirm('Are you sure you want to change the password to ' . $this->argument('password') . '?')) {
                $user->password = bcrypt($this->argument('password'));
                $user->save();
                $this->info("Password changed");
            } else {
                $this->line("Password not changed");
            }
        } else {
            $this->error($this->argument('email') . ' not found');
        }
    }
}
