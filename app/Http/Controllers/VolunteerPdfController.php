<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Services\Reports\VolunteerPdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Downloads one volunteer's detail sheet as PDF. Needs volunteers.view. Logged. */
class VolunteerPdfController extends Controller
{
    public function __invoke(Request $request, Volunteer $volunteer, VolunteerPdf $pdf): Response
    {
        abort_unless($request->user()?->can('volunteers.view'), 403);

        activity('volunteer_access')
            ->causedBy($request->user())
            ->performedOn($volunteer)
            ->withProperties(['action' => 'pdf', 'ip' => $request->ip()])
            ->log('Downloaded volunteer PDF');

        return response($pdf->forVolunteer($volunteer), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$volunteer->registration_id.'.pdf"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
