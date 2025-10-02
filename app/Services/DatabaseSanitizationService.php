<?php

namespace App\Services;

use App\Models\User;
use App\Models\TransactionName;
use Illuminate\Console\Command;
use Hash;

class DatabaseSanitizationService
{
    /**
     * Sanitize all user data and transaction names
     *
     * @param Command $command The command instance for output and progress bars
     * @param string|null $skipUsername Username to skip during sanitization
     * @return void
     */
    public function sanitizeAll(Command $command, ?string $skipUsername = null): void
    {
        $this->sanitizeUsers($command, $skipUsername);
        $this->sanitizeTransactionNames($command);
    }

    /**
     * Sanitize user data
     *
     * @param Command $command The command instance for output and progress bars
     * @param string|null $skipUsername Username to skip during sanitization
     * @return void
     */
    public function sanitizeUsers(Command $command, ?string $skipUsername = null): void
    {
        $command->info('Sanitizing user data...');
        $users = User::all();

        if ($users->count() > 0) {
            $command->withProgressBar($users, function($user) use ($skipUsername) {
                if ($skipUsername && $user->username === $skipUsername) {
                    return;
                }

                // Generate unique username
                do {
                    $user->username = fake()->userName() . fake()->randomNumber(5);
                } while (User::where('username', $user->username)->where('id', '!=', $user->id)->exists());

                // Generate unique email
                do {
                    $user->email = fake()->freeEmail();
                } while (User::where('email', $user->email)->where('id', '!=', $user->id)->exists());

                // Update other sensitive fields
                $user->name = fake()->firstName() . " " . fake()->lastName();
                $user->password = Hash::make($user->username);
                $user->save();
            });
            $command->line('');
        }

        $command->info("Users sanitized");
    }

    /**
     * Sanitize transaction names
     *
     * @param Command $command The command instance for output and progress bars
     * @return void
     */
    public function sanitizeTransactionNames(Command $command): void
    {
        $command->info('Sanitizing transaction names...');
        $transactionNames = TransactionName::all();

        if ($transactionNames->count() > 0) {
            $command->withProgressBar($transactionNames, function($transactionName) {
                // Generate unique transaction name
                do {
                    $transactionName->name = fake()->company();
                } while (TransactionName::where('name', $transactionName->name)->where('id', '!=', $transactionName->id)->exists());

                $transactionName->save();
            });
            $command->line('');
        }

        $command->info("Transaction names sanitized");
    }
}
