<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

use Hash;

class ChangePasswordCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:change-password {username : Username} {new-password? : New Password}";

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
        $user = User::where('username',$this->argument('username'))->first();
        $password = $this->argument('new-password');
        if ($user) {
            if ($password == null) {
              $password = $this->secret('Enter new password');
              $password_confirm = $this->secret('Enter password again to confirm');
              if ($password != $password_confirm) {
                $this->error("Passwords don't match!");
                return 1;
              }
            }
            $this->info($user->username);
            if ($this->confirm('Are you sure you want to change the password for ' . $user->username . '?')) {
                $user->password = Hash::make($password);
                $user->save();
                $this->info("Password changed");
            } else {
                $this->line("Password not changed");
            }
        } else {
            $this->error($this->argument('username') . ' not found');
        }
    }
}
