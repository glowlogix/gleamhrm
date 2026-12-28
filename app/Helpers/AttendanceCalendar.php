<?php

namespace App\Helpers;

use DateTimeImmutable;

class AttendanceCalendar
{
    /**
     * Yield absent workdays as Y-m-d strings, including the start and end dates.
     */
    public static function absentDates(
        ?string $joiningDate,
        string $today,
        array $presentDates,
        array $leaveDates,
        array $weekend
    ): iterable {
        $end = new DateTimeImmutable($today);
        // Without a joining date, keep the summary's existing month-to-date window.
        $start = $joiningDate ? new DateTimeImmutable($joiningDate) : $end->modify('first day of this month');
        $excluded = array_fill_keys(array_merge($presentDates, $leaveDates), true);

        for ($day = $start; $day <= $end; $day = $day->modify('+1 day')) {
            $date = $day->format('Y-m-d');
            if (! isset($excluded[$date]) && ! in_array($day->format('l'), $weekend, true)) {
                yield $date;
            }
        }
    }
}
