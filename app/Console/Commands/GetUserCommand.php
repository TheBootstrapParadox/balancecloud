<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class GetUserCommand extends Command
{
  /**
  * The name and signature of the console command.
  *
  * @var string
  */
  protected $signature = "balance:get-user {email : User EMAIL is expected}";

  /**
  * The console command description.
  *
  * @var string
  */
  protected $description = "Gets a user by email address";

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
      $this->info('Email Address: ');
      $this->line($user->email);
      $this->info('Username: ');
      $this->line($user->username);
      $this->info('Name: ');
      $this->line($user->name);
    } else {
      $this->error($this->argument('email') . ' not found');
    }
  }
}
