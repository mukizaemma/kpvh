<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use DateTimeInterface;

/**
 * Decides whether the yearly festive banner is live, and what it says.
 */
class FestiveSeason
{
    private CarbonImmutable $today;

    public function __construct(
        private string $start,
        private string $end,
        string $timezone,
        ?DateTimeInterface $now = null,
    ) {
        $this->today = CarbonImmutable::instance($now ?? CarbonImmutable::now())->setTimezone($timezone);
    }

    public static function current(): self
    {
        return new self(
            config('festive.start'),
            config('festive.end'),
            config('festive.timezone'),
        );
    }

    public function isActive(): bool
    {
        $day = $this->today->format('m-d');

        return $this->start <= $this->end
            ? $day >= $this->start && $day <= $this->end
            : $day >= $this->start || $day <= $this->end;
    }

    /** Once January starts, the greeting moves on from Christmas. */
    public function isNewYear(): bool
    {
        return $this->today->month === 1;
    }

    public function greeting(): string
    {
        return $this->isNewYear()
            ? "Happy New Year {$this->today->year}"
            : 'Merry Christmas & a Happy New Year';
    }

    /** Changes with each greeting, so closing one never hides the next. */
    public function key(): string
    {
        return ($this->isNewYear() ? 'new-year-' : 'christmas-').$this->today->year;
    }
}
