<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\WhatsNew;

class WhatsNewSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    WhatsNew::where('version_type','like','%')->delete();

    $a = WhatsNew::firstOrCreate([
      'version' => '2022.07.28',
      'version_type' => 'server',
      'updates' => <<<EOS
        A lot of behind-the-scenes improvements have been made to support the mobile app, as well as some analytics which will be used to monitor performance and improve the app in the future.
        Also, started working on the ability to add recurring transactions. While this isn't in the app yet, it will be shortly.
      EOS
    ]);
    $a->created_at = '2022-07-28 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2022.12.27',
      'version_type' => 'server',
      'updates' => <<<EOS
        Added an API call to get a list of transaction totals per month, which you should be seeing in the app at the same time as this feature had to be built on the backend first.
        Please submit your feedback through the contact form.
      EOS
    ]);
    $a->created_at = '2022-12-27 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.2.0',
      'version_type' => 'client',
      'updates' => <<<EOS
        Added auto-complete for transaction names, and disallowed the ability to clear transactions that occur in the future. If you need your future transactions to be cleared, set the transaction date to match the cleared date.
      EOS
    ]);
    $a->created_at = '2021-07-21 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.2.1',
      'version_type' => 'client',
      'updates' => <<<EOS
        Fixed a scrolling issue that plagued iOS devices.
      EOS
    ]);
    $a->created_at = '2021-09-17 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.2.3',
      'version_type' => 'client',
      'updates' => <<<EOS
        Added editable starting balance (in the Account Settings views), and updated some internals.
      EOS
    ]);
    $a->created_at = '2021-12-06 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.3.0',
      'version_type' => 'client',
      'updates' => <<<EOS
        *Added **Dark Mode!!!*** and removed ads for the time being. _But don't you worry, they'll be back!_
      EOS
    ]);
    $a->created_at = '2022-02-28 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.4.0',
      'version_type' => 'client',
      'updates' => <<<EOS
        Added a new screen that shows monthly transaction totals for the selected account. Also re-added this handy "What's New" section!
        Also made a few additional changes that you may not notice except that the app is a bit more performant.
      EOS
    ]);
    $a->created_at = '2022-08-04 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => '2.4.2',
      'version_type' => 'client',
      'updates' => <<<EOS
        Fixed additional scrolling issues on iPhones and iPads. And also, because Apple demands this, added the ability to request deleting an account.
        This will in fact delete all of your data from BalanceCloud so that it can no longer be accessed by anyone, anywhere.
      EOS
    ]);
    $a->created_at = '2022-12-31 00:00:00';
    $a->save();

    $a = WhatsNew::firstOrCreate([
      'version' => 'pwa-2.5.0',
      'version_type' => 'client',
      'updates' => <<<EOS
        **Happy New Year! BalanceCloud is now a web app!**
        * Native app updates will no longer be provided but you can always use BalanceCloud on the web! Enter *app.balancecloud.app* into your Chrome or Safari browser and then Add it to your homescreen for  the same experience, without the bloat of a native iOS or Android app!
        * Also, the Transaction Totals view is working again.

      EOS
    ]);
    $a->created_at = '2024-01-01 00:00:00';
    $a->save();



  }
}
