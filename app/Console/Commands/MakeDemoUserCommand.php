<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Transaction;
use App\Models\UserPreference;
use App\Services\BalanceService;
use App\Services\TransactionsService;
use Carbon\Carbon;
use Illuminate\Console\Command;

use Illuminate\Support\Facades\Hash;

class MakeDemoUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = "balance:demo-user {username : The user to create}";

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Creates a demo user";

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
        $password = Hash::make('password');

        $user = User::factory()->create([
            'username' => $username,
        ]);
        $user->password = $password;
        $user->save();

        $account = $user->accounts()->firstOrCreate([
            'name' => 'Main Checking',
            'starting_balance' => 7345.11
        ]);

        UserPreference::create([
            'user_id' => $user->id,
            'key' => 'currency',
            'value' => '$'
        ]);


        $transactions_list = [
            [
                'account_id' => $account->id,
                'name' => 'Pay',
                'type' => 'deposit',
                'amount' => 2000,
                'cleared' => true,
                'transaction_date' => Carbon::now()->subtract('day', 14)->hour(8)->minute(0)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Pay',
                'type' => 'deposit',
                'amount' => 2000,
                'cleared' => false,
                'transaction_date' => Carbon::now()->subtract('day', 7)->hour(8)->minute(0)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Louisiana Kitchen',
                'type' => 'withdrawal',
                'amount' => 31.98,
                'cleared' => false,
                'transaction_date' => Carbon::now()->subtract('day', 14)->hour(15)->minute(12)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'The Dank Pub',
                'type' => 'withdrawal',
                'amount' => 180.00,
                'cleared' => false,
                'transaction_date' => Carbon::now()->subtract('day', 13)->hour(22)->minute(7)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Twenty Four Seven Bail Bonds',
                'type' => 'withdrawal',
                'amount' => 3000.00,
                'cleared' => false,
                'transaction_date' => Carbon::now()->subtract('day', 11)->hour(9)->minute(33)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Pay',
                'type' => 'deposit',
                'amount' => 2000.00,
                'cleared' => false,
                'transaction_date' => Carbon::now()->subtract('day', 0)->hour(8)->minute(0)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Pay',
                'type' => 'deposit',
                'amount' => 2000.00,
                'cleared' => false,
                'transaction_date' => Carbon::now()->add('day', 7)->hour(8)->minute(00)->toDateTimeString()
            ],
            [
                'account_id' => $account->id,
                'name' => 'Chase Bank',
                'type' => 'withdrawal',
                'amount' => 500.00,
                'cleared' => false,
                'transaction_date' => Carbon::now()->add('day', 3)->hour(8)->minute(00)->toDateTimeString()
            ]
        ];

        $transactions_service = new TransactionsService;
        collect($transactions_list)->each(function ($transaction) use ($transactions_service) {
            $transaction_model = new Transaction($transaction);
            $new_transaction = $transactions_service->addTransaction($transaction_model);
            $this->info("Transaction {$transaction['name']} created");
        });
        $balance_service = new BalanceService();
        $balance_service->updateBalanceForAccount($account->id);
    }
}
