<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/** Serves a volunteer's photo from the private disk, with the same rules as the QR code. */
class VolunteerPhotoController extends Controller
{
    public function __invoke(Request $request, Volunteer $volunteer): Response
    {
        abort_unless(VolunteerQrController::canSee($request, $volunteer), 403);
        abort_if(blank($volunteer->photo), 404);
        abort_unless(Storage::disk('local')->exists($volunteer->photo), 404);

        return Storage::disk('local')->response($volunteer->photo, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
