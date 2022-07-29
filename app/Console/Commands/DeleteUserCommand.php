<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class DeleteUserCommand extends Command
{
  /**
  * The name and signature of the console command.
  *
  * @var string
  */
  protected $signature = "balance:delete-user {username : The username to delete} {--force : Force deletion of all user's data}";

  /**
  * The console command description.
  *
  * @var string
  */
  protected $description = "Deletes a user by their username";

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
    if ($user) {
      if ($this->option('force')) {
        $user->forceDelete();
        $this->warn("{$user->username} has been destroyed");
      } else {
        $user->delete();
        $this->comment("{$user->username} has been deleted.");
      }
    } else {
      $this->error($this->argument('username') . ' not found');
    }
  }
}
