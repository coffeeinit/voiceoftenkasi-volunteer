<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** QR code for one volunteer. Visible only to that volunteer or to an admin who can view volunteers. */
class VolunteerQrController extends Controller
{
    public function __invoke(Request $request, Volunteer $volunteer): Response
    {
        abort_unless(self::canSee($request, $volunteer), 403);

        $result = Builder::create()
            ->writer(new PngWriter)
            ->data($volunteer->registration_id)
            ->size(300)
            ->margin(10)
            ->build();

        return response($result->getString(), 200, [
            'Content-Type' => $result->getMimeType(),
            'Cache-Control' => 'private, no-store',
        ]);
    }

    public static function canSee(Request $request, Volunteer $volunteer): bool
    {
        return auth('volunteer')->id() === $volunteer->id
            || ($request->user()?->can('volunteers.view') ?? false);
    }
}
