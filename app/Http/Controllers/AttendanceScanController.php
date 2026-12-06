<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceScanController extends Controller
{
    public function __invoke(Request $request, AttendanceService $attendanceService): JsonResponse
    {
        abort_unless($request->user()?->can('attendance.create'), 403);

        $data = $request->validate([
            'registration_id' => ['required', 'string'],
            'day_type' => ['nullable', 'in:normal,event'],
        ]);

        $volunteer = Volunteer::where('registration_id', $data['registration_id'])->first();

        if (! $volunteer) {
            return response()->json(['error' => 'No volunteer found for that QR code.'], 404);
        }

        $result = $attendanceService->toggle(
            $volunteer,
            $data['day_type'] ?? 'normal',
            source: 'qr',
            loggedByUserId: $request->user()->id,
        );

        return response()->json([
            'action' => $result['action'],
            'volunteer' => ['full_name' => $volunteer->full_name, 'registration_id' => $volunteer->registration_id],
            'at' => $result['attendance']->fresh()->check_out_at?->toIso8601String()
                ?? $result['attendance']->check_in_at->toIso8601String(),
        ]);
    }
}
