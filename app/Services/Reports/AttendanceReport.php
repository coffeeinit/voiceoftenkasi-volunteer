<?php

namespace App\Services\Reports;

use App\Models\Attendance;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\LazyCollection;

/**
 * Single source of truth for attendance numbers. The page, the Excel file and the PDF all use it,
 * so they cannot disagree. Only completed sessions count: an open session has no end time yet.
 */
class AttendanceReport
{
    /**
     * Turn the ?from and ?to query values into a valid, ordered date range.
     * Defaults to the current month up to today.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    public function range(?string $from, ?string $to): array
    {
        $end = $this->parseDate($to) ?? CarbonImmutable::today();
        $start = $this->parseDate($from) ?? $end->startOfMonth();

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }

    /** One row per volunteer: completed sessions and total hours in the period, highest hours first. */
    public function summary(CarbonInterface $from, CarbonInterface $to): array
    {
        $totals = [];

        foreach ($this->sessions($from, $to) as $attendance) {
            $id = $attendance->volunteer_id;

            $totals[$id] ??= [
                'registration_id' => $attendance->volunteer->registration_id,
                'name' => $attendance->volunteer->full_name,
                'sessions' => 0,
                'hours' => 0.0,
            ];

            $totals[$id]['sessions']++;
            $totals[$id]['hours'] += $attendance->hours();
        }

        foreach ($totals as &$row) {
            $row['hours'] = round($row['hours'], 2);
        }

        $rows = array_values($totals);
        usort($rows, fn (array $a, array $b) => $b['hours'] <=> $a['hours']);

        return $rows;
    }

    /** Every completed session in the period, one per line, for the Excel export. */
    public function sessionRows(CarbonInterface $from, CarbonInterface $to): LazyCollection
    {
        return $this->sessions($from, $to)->map(fn (Attendance $a) => [
            'Registration ID' => $a->volunteer->registration_id,
            'Name' => $a->volunteer->full_name,
            'Day type' => ucfirst($a->day_type),
            'Checked in' => $a->check_in_at->format('Y-m-d H:i'),
            'Checked out' => $a->check_out_at->format('Y-m-d H:i'),
            'Hours' => $a->hours(),
            'Source' => $a->source,
        ]);
    }

    public function totalHours(CarbonInterface $from, CarbonInterface $to): float
    {
        return round(collect($this->summary($from, $to))->sum('hours'), 2);
    }

    /** Streamed in chunks, so a long period does not load everything into memory. */
    private function sessions(CarbonInterface $from, CarbonInterface $to): LazyCollection
    {
        return Attendance::query()
            ->with('volunteer:id,registration_id,first_name,last_name')
            ->whereNotNull('check_out_at')
            ->whereBetween('check_in_at', [$from->startOfDay(), $to->endOfDay()])
            ->orderBy('check_in_at')
            ->lazy(500);
    }

    private function parseDate(?string $value): ?CarbonImmutable
    {
        if (blank($value)) {
            return null;
        }

        $date = CarbonImmutable::createFromFormat('!Y-m-d', $value);

        return $date ? $date : null;
    }
}
