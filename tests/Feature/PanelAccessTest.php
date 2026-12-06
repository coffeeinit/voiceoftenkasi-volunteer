<?php

namespace Tests\Feature;

use App\Livewire\Auth\SignIn;
use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class PanelAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesAndPermissionsSeeder::class);
        RateLimiter::clear('');
    }

    private function makeVolunteer(string $password = 'secret123'): Volunteer
    {
        return Volunteer::create([
            'first_name' => 'Test', 'last_name' => 'Volunteer', 'password' => $password,
            'blood_group' => 'O+', 'contact_no' => '9000000000', 'whatsapp_no' => '9000000000',
            'qualification' => 'B.E.', 'occupation' => 'Engineer', 'address1' => 'Street',
            'city' => 'Tenkasi', 'state' => 'Tamil Nadu', 'zip' => '627811', 'donate' => 'Yes',
            'days' => ['Saturday'], 'interests' => ['Education'], 'motto' => 'Helping out.',
        ]);
    }

    private function makeAdmin(string $role = 'Super Admin', string $password = 'admin-secret'): User
    {
        $user = User::create([
            'name' => 'Admin '.$role,
            'email' => strtolower(str_replace(' ', '', $role)).'@example.com',
            'password' => $password,
        ]);

        $user->assignRole($role);

        return $user;
    }

    public function test_guests_are_sent_to_the_shared_login_from_both_panels(): void
    {
        $this->get('/volunteer')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_the_old_panel_login_pages_are_gone(): void
    {
        $this->get('/volunteer/login')->assertNotFound();
        $this->get('/admin/login')->assertNotFound();
    }

    public function test_the_shared_login_page_is_public(): void
    {
        $this->get('/login')->assertOk()->assertSee('Registration ID or email');
    }

    public function test_a_volunteer_signs_in_at_the_shared_login_and_lands_on_their_panel(): void
    {
        $volunteer = $this->makeVolunteer();

        Livewire::test(SignIn::class)
            ->set('identifier', $volunteer->registration_id)
            ->set('password', 'secret123')
            ->call('authenticate')
            ->assertRedirect('/volunteer');

        $this->assertTrue(auth('volunteer')->check());
        $this->assertTrue(auth('web')->guest());
    }

    public function test_an_admin_signs_in_at_the_shared_login_and_lands_on_the_admin_panel(): void
    {
        $admin = $this->makeAdmin();

        Livewire::test(SignIn::class)
            ->set('identifier', $admin->email)
            ->set('password', 'admin-secret')
            ->call('authenticate')
            ->assertRedirect('/admin');

        $this->assertTrue(auth('web')->check());
        $this->assertTrue(auth('volunteer')->guest());
    }

    public function test_a_wrong_password_gets_the_same_message_for_volunteers_and_admins(): void
    {
        $volunteer = $this->makeVolunteer();
        $admin = $this->makeAdmin();

        Livewire::test(SignIn::class)
            ->set('identifier', $volunteer->registration_id)->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['identifier' => "Those details don't match our records."]);

        Livewire::test(SignIn::class)
            ->set('identifier', $admin->email)->set('password', 'wrong-password')
            ->call('authenticate')
            ->assertHasErrors(['identifier' => "Those details don't match our records."]);

        $this->assertTrue(auth('web')->guest());
        $this->assertTrue(auth('volunteer')->guest());
    }

    public function test_an_unknown_identifier_gets_the_same_message(): void
    {
        Livewire::test(SignIn::class)
            ->set('identifier', 'nobody@example.com')->set('password', 'whatever')
            ->call('authenticate')
            ->assertHasErrors(['identifier' => "Those details don't match our records."]);
    }

    public function test_an_admin_with_no_role_cannot_sign_in(): void
    {
        $user = User::create(['name' => 'No role', 'email' => 'norole@example.com', 'password' => 'admin-secret']);

        Livewire::test(SignIn::class)
            ->set('identifier', $user->email)->set('password', 'admin-secret')
            ->call('authenticate')
            ->assertHasErrors(['identifier']);

        $this->assertTrue(auth('web')->guest());
    }

    public function test_repeated_failures_lock_the_sign_in_for_a_while(): void
    {
        $volunteer = $this->makeVolunteer();

        $component = Livewire::test(SignIn::class)
            ->set('identifier', $volunteer->registration_id);

        for ($i = 0; $i < 5; $i++) {
            $component->set('password', 'wrong-password')->call('authenticate');
        }

        $component->set('password', 'secret123')
            ->call('authenticate')
            ->assertHasErrors(['identifier']);

        $this->assertTrue(auth('volunteer')->guest());
    }

    public function test_a_volunteer_cannot_open_the_admin_panel(): void
    {
        $this->actingAs($this->makeVolunteer(), 'volunteer')
            ->get('/admin')
            ->assertRedirect('/login');
    }

    public function test_an_admin_is_not_allowed_into_the_volunteer_panel(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get('/volunteer')
            ->assertForbidden();
    }

    public function test_a_volunteer_can_open_their_own_dashboard(): void
    {
        $this->actingAs($this->makeVolunteer(), 'volunteer')
            ->get('/volunteer')
            ->assertOk();
    }
}
