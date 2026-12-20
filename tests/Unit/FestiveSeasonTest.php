<?php

namespace Tests\Unit;

use App\Support\FestiveSeason;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class FestiveSeasonTest extends TestCase
{
    private function at(string $utc): FestiveSeason
    {
        return new FestiveSeason('12-15', '01-15', 'Africa/Kigali', new DateTimeImmutable($utc.' UTC'));
    }

    public function test_it_runs_from_15_december_to_15_january_kigali_time_every_year(): void
    {
        // Kigali is UTC+2, so each local day starts at 22:00 UTC the day before.
        foreach ([2026, 2027, 2035] as $year) {
            $next = $year + 1;

            $this->assertFalse($this->at("$year-12-14 21:59:59")->isActive());
            $this->assertTrue($this->at("$year-12-14 22:00:00")->isActive());
            $this->assertTrue($this->at("$year-12-31 23:00:00")->isActive());
            $this->assertTrue($this->at("$next-01-15 21:59:59")->isActive());
            $this->assertFalse($this->at("$next-01-15 22:00:00")->isActive());
            $this->assertFalse($this->at("$year-07-01 12:00:00")->isActive());
        }
    }

    public function test_the_greeting_changes_at_midnight_on_new_year(): void
    {
        $before = $this->at('2026-12-31 21:59:59');
        $after = $this->at('2026-12-31 22:00:00');

        $this->assertSame('Merry Christmas & a Happy New Year', $before->greeting());
        $this->assertSame('Happy New Year 2027', $after->greeting());
        $this->assertNotSame($before->key(), $after->key());
    }
}
