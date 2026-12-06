<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;
use Tests\TestCase;

class VolunteerDataAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function makeVolunteer(string $first = 'Test'): Volunteer
    {
        return Volunteer::create([
            'first_name' => $first, 'last_name' => 'Volunteer', 'password' => 'secret123',
            'blood_group' => 'O+', 'contact_no' => '9000000000', 'whatsapp_no' => '9000000000',
            'qualification' => 'B.E.', 'occupation' => 'Engineer', 'address1' => 'Street',
            'city' => 'Tenkasi', 'state' => 'Tamil Nadu', 'zip' => '627811', 'donate' => 'Yes',
            'days' => ['Saturday'], 'interests' => ['Education'], 'motto' => 'Helping out.',
        ]);
    }

    private function admin(string $role): User
    {
        $user = User::create([
            'name' => $role, 'email' => strtolower(str_replace(' ', '', $role)).'@example.com', 'password' => 'admin-secret',
        ]);

        $user->assignRole($role);

        return $user;
    }

    public function test_qr_code_is_visible_to_its_own_volunteer(): void
    {
        $volunteer = $this->makeVolunteer();

        $this->actingAs($volunteer, 'volunteer')->get(route('volunteers.qr', $volunteer))->assertOk();
    }

    public function test_qr_code_is_not_visible_to_another_volunteer_or_a_guest(): void
    {
        $mine = $this->makeVolunteer('Mine');
        $theirs = $this->makeVolunteer('Theirs');

        $this->actingAs($mine, 'volunteer')->get(route('volunteers.qr', $theirs))->assertForbidden();
        $this->get(route('volunteers.qr', $theirs))->assertForbidden();
    }

    public function test_qr_code_is_visible_to_an_admin_with_volunteers_view(): void
    {
        $volunteer = $this->makeVolunteer();

        $this->actingAs($this->admin('Viewer'))->get(route('volunteers.qr', $volunteer))->assertOk();
    }

    public function test_an_admin_without_volunteers_view_cannot_see_the_qr_code(): void
    {
        $volunteer = $this->makeVolunteer();

        $this->actingAs($this->admin('Document Manager'))->get(route('volunteers.qr', $volunteer))->assertForbidden();
    }

    public function test_print_sheet_needs_volunteers_view_and_is_logged(): void
    {
        $volunteer = $this->makeVolunteer();
        $viewer = $this->admin('Viewer');

        $this->actingAs($viewer)->get(route('volunteers.print', $volunteer))
            ->assertOk()
            ->assertSee($volunteer->registration_id);

        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'volunteer_access',
            'causer_id' => $viewer->id,
            'subject_id' => $volunteer->id,
        ]);

        $this->actingAs($this->admin('Document Manager'))
            ->get(route('volunteers.print', $volunteer))
            ->assertForbidden();
    }

    public function test_print_sheet_is_not_available_to_a_volunteer(): void
    {
        $volunteer = $this->makeVolunteer();

        $this->actingAs($volunteer, 'volunteer')->get(route('volunteers.print', $volunteer))->assertRedirect('/login');
    }

    public function test_changing_a_personal_field_is_recorded_but_password_is_not(): void
    {
        $volunteer = $this->makeVolunteer();

        $volunteer->update(['city' => 'Madurai']);
        $volunteer->update(['password' => 'a-new-password']);

        $change = Activity::where('log_name', 'volunteer_changes')->latest('id')->first();

        $this->assertNotNull($change);
        $this->assertArrayHasKey('city', $change->attribute_changes->toArray()['attributes']);
        $this->assertArrayNotHasKey('password', $change->attribute_changes->toArray()['attributes'] ?? []);
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
