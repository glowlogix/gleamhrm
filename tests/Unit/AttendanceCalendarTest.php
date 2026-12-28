<?php

namespace Tests\Unit;

use App\Helpers\AttendanceCalendar;
use PHPUnit\Framework\TestCase;

class AttendanceCalendarTest extends TestCase
{
    public function testMidMonthHireDoesNotAccumulateEarlierAbsences()
    {
        $days = AttendanceCalendar::absentDates(
            '2026-12-15', '2026-12-18', ['2026-12-16'], ['2026-12-17'], ['Saturday', 'Sunday']
        );

        $this->assertSame(['2026-12-15', '2026-12-18'], iterator_to_array($days));
    }

    public function testFutureHireHasNoAbsences()
    {
        $days = AttendanceCalendar::absentDates('2026-12-16', '2026-12-15', [], [], []);

        $this->assertSame([], iterator_to_array($days));
    }

    public function testJoiningTodayIsIncluded()
    {
        $days = AttendanceCalendar::absentDates('2026-12-15', '2026-12-15', [], [], []);

        $this->assertSame(['2026-12-15'], iterator_to_array($days));
    }

    public function testHistoricalCalendarRetainsEarlierMonthsAndRespectsBranchWeekends()
    {
        $days = AttendanceCalendar::absentDates(
            '2025-12-31', '2026-01-04', [], [], ['Friday', 'Saturday']
        );

        $this->assertSame(['2025-12-31', '2026-01-01', '2026-01-04'], iterator_to_array($days));
    }

    public function testMissingJoiningDateUsesTheCurrentMonth()
    {
        $days = AttendanceCalendar::absentDates(null, '2026-01-02', [], [], []);

        $this->assertSame(['2026-01-01', '2026-01-02'], iterator_to_array($days));
    }
}
