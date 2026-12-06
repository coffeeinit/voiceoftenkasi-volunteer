<?php

namespace Tests\Feature;

use App\Models\Volunteer;
use App\Services\AttendanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private function makeVolunteer(): Volunteer
    {
        return Volunteer::create([
            'first_name' => 'Test', 'last_name' => 'Volunteer', 'password' => bcrypt('secret123'),
            'blood_group' => 'O+', 'contact_no' => '9000000000', 'whatsapp_no' => '9000000000',
            'qualification' => 'B.E.', 'occupation' => 'Engineer', 'address1' => 'Street',
            'city' => 'Tenkasi', 'state' => 'Tamil Nadu', 'zip' => '627811', 'donate' => 'Yes',
            'days' => ['Saturday'], 'interests' => ['Education'], 'motto' => 'Helping out.',
        ]);
    }

    public function test_first_toggle_checks_in_and_second_toggle_checks_out(): void
    {
        $volunteer = $this->makeVolunteer();
        $service = app(AttendanceService::class);

        $first = $service->toggle($volunteer, 'event', 'manual');
        $this->assertSame('checked_in', $first['action']);
        $this->assertNull($first['attendance']->check_out_at);

        $second = $service->toggle($volunteer, 'event', 'manual');
        $this->assertSame('checked_out', $second['action']);
        $this->assertSame($first['attendance']->id, $second['attendance']->id);
        $this->assertNotNull($second['attendance']->check_out_at);
    }

    public function test_a_session_spanning_midnight_is_not_cut_off(): void
    {
        $volunteer = $this->makeVolunteer();
        $service = app(AttendanceService::class);

        $checkIn = now()->setTime(23, 0);
        $this->travelTo($checkIn);
        $service->toggle($volunteer, 'event', 'manual');

        $checkOut = $checkIn->copy()->addHours(3); // 02:00 the next day
        $this->travelTo($checkOut);
        $result = $service->toggle($volunteer, 'event', 'manual');

        $this->assertSame('checked_out', $result['action']);
        $this->assertEqualsWithDelta(3.0, $result['attendance']->hours(), 0.01);
    }

    public function test_total_hours_sums_closed_sessions(): void
    {
        $volunteer = $this->makeVolunteer();
        $volunteer->attendances()->create([
            'day_type' => 'normal', 'check_in_at' => now()->subHours(5), 'check_out_at' => now()->subHours(3),
        ]);
        $volunteer->attendances()->create([
            'day_type' => 'normal', 'check_in_at' => now()->subHours(2), 'check_out_at' => now()->subHour(),
        ]);

        $volunteer->load('attendances');

        $this->assertEqualsWithDelta(3.0, $volunteer->totalHours(), 0.01);
    }
}
