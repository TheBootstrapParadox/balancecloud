<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Helpers\RegisterUser;
use Illuminate\Console\Command;

use Hash;

class CreateUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:create-user {username : The new user's username} {new-password? : Password}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Creates a new User";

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
        $username = $this->argument('username');
        $password = $this->argument('new-password');
        if ($password == null) {
          $password = $this->secret('Enter new password');
          $password_confirm = $this->secret('Enter password again to confirm');
          if ($password != $password_confirm) {
            $this->error("Passwords don't match!");
            return 1;
          }
        }

        $user = RegisterUser::create([
          'username' => $username,
          'password' => $password
        ]);

        $this->info("New User {$user->id} created");
    }
}
