<?php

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
    WhatsNew::firstOrCreate([
      'version' => '2020.06.20',
      'updates' => <<<EOS
*Fixed:*

* Adding notes to transactions now works.
* Forgetting to enter a transaction name doesn't completely break the app down.
EOS
    ]);
    WhatsNew::firstOrCreate([
      'version' => '2020.11.12',
      'updates' => <<<EOS
*Added:*

* Deleting transactions.
EOS
    ]);

    WhatsNew::firstOrCreate([
      'version' => '2021.01.06',
      'updates' => <<<EOS
*Added:*

*Fixed:*

* Some issues around filtering transactions.
* This view if you're looking at it on an iPad or other tablet.

*Added:*

* There's now a "Days back" filter, so you can filter transactions back from 1 day to 1 year.
* Settings view

*Changed:*

* Transactions Filter looks a little different now.
* Some internal stuff so that this can be a hybrid mobile app in the future!
EOS
    ]);
  }
}
