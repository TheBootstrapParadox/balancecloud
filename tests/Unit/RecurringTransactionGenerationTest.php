<?php

namespace Tests\Unit;

use App\Jobs\ProcessRecurringTransactionsJob;
use App\Models\RecurringTransaction;
use Carbon\Carbon;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RecurringTransactionGenerationTest extends TestCase
{
    #[Test]
    public function iterator_attribute_casts_to_string_not_integer()
    {
        $recurring = new RecurringTransaction(['iterator' => 'yearly']);

        $this->assertSame('yearly', $recurring->iterator);
    }

    #[Test]
    public function each_supported_iterator_advances_the_due_date_forward()
    {
        $job = new ProcessRecurringTransactionsJob();

        $cases = [
            'daily' => fn (Carbon $c) => $c->copy()->addDay(),
            'weekly' => fn (Carbon $c) => $c->copy()->addWeek(),
            'monthly' => fn (Carbon $c) => $c->copy()->addMonth(),
            'yearly' => fn (Carbon $c) => $c->copy()->addYear(),
        ];

        foreach ($cases as $iterator => $expected) {
            $latest = Carbon::parse('2026-01-01 00:00:00');
            $result = $job->getTransactionDate(0.0, 1, $iterator, $latest->copy());

            $this->assertTrue($result->greaterThan($latest), "Iterator {$iterator} did not advance the due date forward");
            $this->assertTrue($result->equalTo($expected($latest)), "Iterator {$iterator} did not advance by the expected interval");
        }
    }

    #[Test]
    public function create_prior_to_iterator_is_always_interpreted_as_days()
    {
        $job = new ProcessRecurringTransactionsJob();

        $cases = [
            'daily' => fn (Carbon $c) => $c->copy()->addDay(),
            'weekly' => fn (Carbon $c) => $c->copy()->addWeek(),
            'monthly' => fn (Carbon $c) => $c->copy()->addMonth(),
            'yearly' => fn (Carbon $c) => $c->copy()->addYear(),
        ];

        foreach ($cases as $iterator => $withoutPriorTo) {
            $latest = Carbon::parse('2026-01-01 00:00:00');
            $result = $job->getTransactionDate(5.0, 1, $iterator, $latest->copy());
            $expected = $withoutPriorTo($latest)->subDays(5);

            $this->assertTrue(
                $result->equalTo($expected),
                "Iterator {$iterator} did not subtract create_prior_to_iterator as days"
            );
        }
    }

    #[Test]
    public function unsupported_iterator_throws_instead_of_silently_returning_unchanged()
    {
        $job = new ProcessRecurringTransactionsJob();

        $this->expectException(\InvalidArgumentException::class);

        $job->getTransactionDate(0.0, 1, 'hourly', Carbon::now());
    }
}
