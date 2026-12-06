<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Volunteer;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Toggle a volunteer's attendance session.
     *
     * A database lock on the volunteer row prevents two simultaneous scans
     * from creating two open sessions for the same volunteer.
     *
     * @return array{action: 'checked_in'|'checked_out', attendance: Attendance}
     */
    public function toggle(
        Volunteer $volunteer,
        string $dayType = 'normal',
        string $source = 'manual',
        ?int $loggedByUserId = null,
    ): array {
        return DB::transaction(function () use ($volunteer, $dayType, $source, $loggedByUserId): array {
            $lockedVolunteer = Volunteer::query()
                ->lockForUpdate()
                ->findOrFail($volunteer->getKey());

            $openAttendance = $lockedVolunteer->openAttendance();

            if ($openAttendance) {
                $openAttendance->update(['check_out_at' => now()]);

                return [
                    'action' => 'checked_out',
                    'attendance' => $openAttendance->refresh(),
                ];
            }

            $attendance = $lockedVolunteer->attendances()->create([
                'day_type' => in_array($dayType, ['normal', 'event'], true) ? $dayType : 'normal',
                'check_in_at' => now(),
                'source' => in_array($source, ['manual', 'qr'], true) ? $source : 'manual',
                'logged_by_user_id' => $loggedByUserId,
            ]);

            return [
                'action' => 'checked_in',
                'attendance' => $attendance,
            ];
        });
    }
}
