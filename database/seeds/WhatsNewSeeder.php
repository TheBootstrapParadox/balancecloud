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

* Deleting transactions has been added to the API
EOS
    ]);
  }
}
