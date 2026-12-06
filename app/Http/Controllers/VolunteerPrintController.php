<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/** Printable detail sheet for one volunteer. Opened in a new tab from the admin panel and logged. */
class VolunteerPrintController extends Controller
{
    public function __invoke(Request $request, Volunteer $volunteer): View
    {
        abort_unless($request->user()?->can('volunteers.view'), 403);

        activity('volunteer_access')
            ->causedBy($request->user())
            ->performedOn($volunteer)
            ->withProperties(['action' => 'print', 'ip' => $request->ip()])
            ->log('Printed volunteer detail sheet');

        $volunteer->load('attendances');

        return view('admin.volunteer-print', [
            'volunteer' => $volunteer,
            'totalHours' => $volunteer->totalHours(),
        ]);
    }
}
