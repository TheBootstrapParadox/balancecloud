<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;

class DashboardControllerTimeRangeTest extends TestCase
{
    use DatabaseTransactions;

    protected $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new DashboardController();
    }

    #[Test]
    public function new_users_by_month_returns_complete_12_month_range()
    {
        // Create a user from 6 months ago to have some test data
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        User::factory()->create(['created_at' => $sixMonthsAgo]);

        $result = $this->controller->getNewUsersByMonth();

        // Should return exactly 12 months
        $this->assertCount(12, $result);

        // Check that all months from 11 months ago to now are included
        $expectedMonths = collect();
        for ($i = 11; $i >= 0; $i--) {
            $expectedMonths->push(Carbon::now()->subMonths($i)->format('Y-m'));
        }

        $actualMonths = $result->keys();

        $this->assertEquals($expectedMonths->toArray(), $actualMonths->toArray());

        // The month with the created user should have count 1
        $sixMonthsAgoKey = $sixMonthsAgo->format('Y-m');
        $this->assertEquals(1, $result[$sixMonthsAgoKey]);

        // All other months should have count 0
        $result->each(function ($count, $month) use ($sixMonthsAgoKey) {
            if ($month !== $sixMonthsAgoKey) {
                $this->assertEquals(0, $count, "Month {$month} should have 0 users");
            }
        });
    }

    #[Test]
    public function daily_users_returns_complete_30_day_range()
    {
        // Test with no data first - this should still return 30 days with zeros
        $result = $this->controller->getDailyUsers();

        // Should return exactly 30 days
        $this->assertCount(30, $result);

        // Check that all days from 29 days ago to today are included
        $expectedDays = collect();
        for ($i = 29; $i >= 0; $i--) {
            $expectedDays->push(Carbon::now()->subDays($i)->format('Y-m-d'));
        }

        $actualDays = $result->keys();

        $this->assertEquals($expectedDays->toArray(), $actualDays->toArray());

        // All days should have count 0 when no transactions exist
        $result->each(function ($count, $day) {
            $this->assertEquals(0, $count, "Day {$day} should have 0 users when no transactions exist");
        });
    }

    #[Test]
    public function new_users_by_month_with_no_data_returns_all_zeros()
    {
        // Don't create any users - test with empty data
        $result = $this->controller->getNewUsersByMonth();

        // Should still return 12 months
        $this->assertCount(12, $result);

        // All months should have count 0
        $result->each(function ($count, $month) {
            $this->assertEquals(0, $count, "Month {$month} should have 0 users when no data exists");
        });
    }

    #[Test]
    public function daily_users_with_no_data_returns_all_zeros()
    {
        // Don't create any transactions - test with empty data
        $result = $this->controller->getDailyUsers();

        // Should still return 30 days
        $this->assertCount(30, $result);

        // All days should have count 0
        $result->each(function ($count, $day) {
            $this->assertEquals(0, $count, "Day {$day} should have 0 users when no data exists");
        });
    }

    #[Test]
    public function date_ranges_are_correctly_ordered_from_oldest_to_newest()
    {
        $monthsResult = $this->controller->getNewUsersByMonth();
        $daysResult = $this->controller->getDailyUsers();

        // Check months are in chronological order
        $monthKeys = $monthsResult->keys()->toArray();
        $sortedMonthKeys = collect($monthKeys)->sort()->values()->toArray();
        $this->assertEquals($sortedMonthKeys, $monthKeys, 'Months should be in chronological order');

        // Check days are in chronological order
        $dayKeys = $daysResult->keys()->toArray();
        $sortedDayKeys = collect($dayKeys)->sort()->values()->toArray();
        $this->assertEquals($sortedDayKeys, $dayKeys, 'Days should be in chronological order');
    }

    #[Test]
    public function current_month_and_day_are_included_in_results()
    {
        $monthsResult = $this->controller->getNewUsersByMonth();
        $daysResult = $this->controller->getDailyUsers();

        $currentMonth = Carbon::now()->format('Y-m');
        $currentDay = Carbon::now()->format('Y-m-d');

        $this->assertTrue($monthsResult->has($currentMonth), 'Current month should be included');
        $this->assertTrue($daysResult->has($currentDay), 'Current day should be included');
    }

    #[Test]
    public function exactly_12_months_ago_is_included()
    {
        $monthsResult = $this->controller->getNewUsersByMonth();

        $elevenMonthsAgo = Carbon::now()->subMonths(11)->format('Y-m');
        $twelveMonthsAgo = Carbon::now()->subMonths(12)->format('Y-m');

        $this->assertTrue($monthsResult->has($elevenMonthsAgo), '11 months ago should be included');
        $this->assertFalse($monthsResult->has($twelveMonthsAgo), '12 months ago should NOT be included');
    }

    #[Test]
    public function exactly_30_days_ago_is_included()
    {
        $daysResult = $this->controller->getDailyUsers();

        $twentyNineDaysAgo = Carbon::now()->subDays(29)->format('Y-m-d');
        $thirtyDaysAgo = Carbon::now()->subDays(30)->format('Y-m-d');

        $this->assertTrue($daysResult->has($twentyNineDaysAgo), '29 days ago should be included');
        $this->assertFalse($daysResult->has($thirtyDaysAgo), '30 days ago should NOT be included');
    }
}
