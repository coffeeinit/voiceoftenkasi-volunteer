<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Volunteer;
use App\Services\Reports\AttendanceReport;
use App\Services\Reports\VolunteerExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelWriter;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Downloads for reports. All need reports.export. */
class ReportExportController extends Controller
{
    public function attendanceExcel(Request $request, AttendanceReport $report): StreamedResponse
    {
        abort_unless($request->user()?->can('reports.export'), 403);

        [$from, $to] = $report->range($request->query('from'), $request->query('to'));

        return SimpleExcelWriter::streamDownload(self::fileName('attendance', $from, $to, 'xlsx'))
            ->addRows($report->sessionRows($from, $to))
            ->toBrowser();
    }

    public function attendancePdf(Request $request, AttendanceReport $report): Response
    {
        abort_unless($request->user()?->can('reports.export'), 403);

        [$from, $to] = $report->range($request->query('from'), $request->query('to'));

        return Pdf::loadView('admin.pdf.attendance', [
            'from' => $from,
            'to' => $to,
            'rows' => $report->summary($from, $to),
            'totalHours' => $report->totalHours($from, $to),
            'generatedAt' => now(),
        ])->download(self::fileName('attendance', $from, $to, 'pdf'));
    }

    public function volunteersExcel(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->can('reports.export'), 403);

        return SimpleExcelWriter::streamDownload('volunteers-'.now()->format('Y-m-d').'.xlsx')
            ->addRows(VolunteerExport::rows())
            ->toBrowser();
    }

    private static function fileName(string $name, $from, $to, string $ext): string
    {
        return "{$name}-{$from->format('Y-m-d')}-to-{$to->format('Y-m-d')}.{$ext}";
    }
}
