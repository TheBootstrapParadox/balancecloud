<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\TransactionName;
use Illuminate\Console\Command;

use Hash;

class SanitizeDbCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:sanitize {skip? : Username to skip}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Sanitizes user data and transaction names.";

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
        $skip = $this->argument('skip');
        if (!$skip && $this->confirm("No username to skip. Continue?") === false) {
            return;
        }
        $this->withProgressBar(User::all(), function($user) use ($skip) {
            if ($skip && $user->username === $skip) return;
            do {
                $user->username = fake()->userName() . fake()->randomNumber(5);
            } while (sizeof(User::where('username', $user->username)->get()) > 0);
            do {
                $user->email = fake()->freeEmail();
            } while (sizeof(User::where('email', $user->email)->get()) > 0);
            $user->name = fake()->firstName() . " " . fake()->lastName();
            $user->password = Hash::make($user->username);
            $user->save();
        });
        $this->line('');
        $this->info("Users sanitized");

        $this->withProgressBar(TransactionName::all(), function($transaction_name) {
            do {
                $transaction_name->name = fake()->company();
            } while (sizeof(TransactionName::where('name', $transaction_name->name)->get()) > 0);
            $transaction_name->save();
        });

        $this->line('');
        $this->info("Transaction names sanitized");
    }
}
