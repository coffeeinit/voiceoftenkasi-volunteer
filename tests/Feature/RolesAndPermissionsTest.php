<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesAndPermissionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
    }

    private function adminWithRole(string $role): User
    {
        $user = User::create([
            'name' => $role, 'email' => strtolower(str_replace(' ', '', $role)).'@example.com',
            'password' => 'admin-secret',
        ]);

        $user->assignRole($role);

        return $user;
    }

    public function test_an_admin_account_without_a_role_cannot_enter_the_admin_panel(): void
    {
        $user = User::create([
            'name' => 'No role', 'email' => 'norole@example.com', 'password' => 'admin-secret',
        ]);

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_viewer_can_see_volunteers_but_not_create_them(): void
    {
        $viewer = $this->adminWithRole('Viewer');

        $this->actingAs($viewer)->get('/admin/volunteers')->assertOk();
        $this->actingAs($viewer)->get('/admin/volunteers/create')->assertForbidden();
    }

    public function test_document_manager_cannot_open_volunteers(): void
    {
        $manager = $this->adminWithRole('Document Manager');

        $this->actingAs($manager)->get('/admin/volunteers')->assertForbidden();
        $this->actingAs($manager)->get('/admin/documents')->assertOk();
    }

    public function test_attendance_manager_can_open_attendance_log_but_not_user_admin(): void
    {
        $manager = $this->adminWithRole('Attendance Manager');

        $this->actingAs($manager)->get('/admin/attendance-log')->assertOk();
        $this->actingAs($manager)->get('/admin/users')->assertForbidden();
    }

    public function test_only_super_admin_and_administrator_can_manage_admin_users(): void
    {
        $this->actingAs($this->adminWithRole('Super Admin'))->get('/admin/users')->assertOk();
        $this->actingAs($this->adminWithRole('Administrator'))->get('/admin/users')->assertOk();
        $this->actingAs($this->adminWithRole('Volunteer Manager'))->get('/admin/users')->assertForbidden();
    }

    public function test_scanning_requires_attendance_create_permission(): void
    {
        $viewer = $this->adminWithRole('Viewer');

        $this->actingAs($viewer)
            ->postJson('/admin-api/attendance/scan', ['registration_id' => 'VT-X'])
            ->assertForbidden();
    }

    public function test_the_grant_command_assigns_a_role(): void
    {
        $user = User::create([
            'name' => 'Grant me', 'email' => 'grant@example.com', 'password' => 'admin-secret',
        ]);

        $this->artisan('admin:grant', ['email' => 'grant@example.com', 'role' => 'Viewer'])
            ->assertExitCode(0);

        $this->assertTrue($user->fresh()->hasRole('Viewer'));
    }
}
