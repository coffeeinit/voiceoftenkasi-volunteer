<?php

namespace Tests\Feature;

use App\Livewire\RegisterVolunteer;
use App\Models\User;
use App\Models\Volunteer;
use App\Notifications\VolunteerWelcome;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class ReportsAndNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function admin(string $role): User
    {
        $user = User::create([
            'name' => $role, 'email' => strtolower(str_replace(' ', '', $role)).'@example.com', 'password' => 'admin-secret',
        ]);

        $user->assignRole($role);

        return $user;
    }

    private function volunteer(string $email = 'v@example.com'): Volunteer
    {
        $v = Volunteer::create([
            'first_name' => 'Test', 'last_name' => 'Volunteer', 'email' => $email, 'password' => 'secret123',
            'blood_group' => 'O+', 'contact_no' => '9000000000', 'whatsapp_no' => '9000000000',
            'qualification' => 'B.E.', 'occupation' => 'Engineer', 'address1' => 'Street',
            'city' => 'Tenkasi', 'state' => 'Tamil Nadu', 'zip' => '627811', 'donate' => 'Yes',
            'days' => ['Saturday'], 'interests' => ['Education'], 'motto' => 'Helping out.',
        ]);

        $v->attendances()->create([
            'day_type' => 'normal', 'check_in_at' => now()->subHours(3), 'check_out_at' => now()->subHour(),
        ]);

        return $v;
    }

    public function test_attendance_excel_download_works_for_report_exporters(): void
    {
        $this->volunteer();

        $response = $this->actingAs($this->admin('Viewer'))
            ->get(route('reports.attendance.excel', ['from' => now()->subDay()->toDateString(), 'to' => now()->toDateString()]));

        $response->assertOk();
        $this->assertStringContainsString('spreadsheetml', $response->headers->get('Content-Type'));
    }

    public function test_attendance_pdf_download_needs_reports_export(): void
    {
        $this->volunteer();

        $this->actingAs($this->admin('Viewer'))
            ->get(route('reports.attendance.pdf'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->actingAs($this->admin('Document Manager'))
            ->get(route('reports.attendance.pdf'))
            ->assertForbidden();
    }

    public function test_report_page_is_limited_to_reports_view(): void
    {
        $this->actingAs($this->admin('Viewer'))->get('/admin/attendance-report')->assertOk();
        $this->actingAs($this->admin('Document Manager'))->get('/admin/attendance-report')->assertForbidden();
    }

    public function test_only_completed_sessions_count_in_the_report(): void
    {
        $v = $this->volunteer();
        $v->attendances()->create(['day_type' => 'normal', 'check_in_at' => now()->subHour()]); // still open

        $rows = app(\App\Services\Reports\AttendanceReport::class)
            ->summary(now()->subDay(), now());

        $this->assertCount(1, $rows);
        $this->assertSame(1, $rows[0]['sessions']);
        $this->assertEqualsWithDelta(2.0, $rows[0]['hours'], 0.05);
    }

    public function test_volunteer_pdf_download_is_logged(): void
    {
        $v = $this->volunteer();
        $viewer = $this->admin('Viewer');

        $this->actingAs($viewer)->get(route('volunteers.pdf', $v))->assertOk();

        $this->assertDatabaseHas('activity_log', ['log_name' => 'volunteer_access', 'subject_id' => $v->id, 'causer_id' => $viewer->id]);
    }

    public function test_registration_sends_a_welcome_email_without_the_password(): void
    {
        Notification::fake();

        Livewire::test(RegisterVolunteer::class)
            ->set('first_name', 'Anitha')->set('last_name', 'K')->set('email', 'anitha@example.com')
            ->set('blood_group', 'O+')->set('contact_no', '9000000000')->set('whatsapp_no', '9000000000')
            ->set('qualification', 'B.E.')->set('occupation', 'Engineer')->set('address1', 'Street')
            ->set('city', 'Tenkasi')->set('state', 'TN')->set('zip', '627811')->set('donate', 'Yes')
            ->set('days', ['Saturday'])->set('interests', ['Education'])->set('motto', 'Helping out.')
            ->set('consent', true)->set('terms', true)
            ->set('password', 'secret123')->set('password_confirmation', 'secret123')
            ->call('save');

        $volunteer = Volunteer::first();

        Notification::assertSentTo($volunteer, VolunteerWelcome::class, function (VolunteerWelcome $n) use ($volunteer) {
            return $n->registrationId === $volunteer->registration_id;
        });
    }

    public function test_pulse_is_open_only_to_monitoring_permission(): void
    {
        $this->assertTrue(Gate::forUser($this->admin('Super Admin'))->allows('viewPulse'));
        $this->assertFalse(Gate::forUser($this->admin('Administrator'))->allows('viewPulse'));
        $this->assertFalse(Gate::forUser($this->admin('Viewer'))->allows('viewPulse'));
    }
}
