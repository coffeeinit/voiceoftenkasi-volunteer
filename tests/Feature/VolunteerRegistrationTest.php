<?php

namespace Tests\Feature;

use App\Livewire\RegisterVolunteer;
use App\Models\Volunteer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VolunteerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_marketing_page_is_public(): void
    {
        $this->get('/')->assertOk()->assertSee('Become a volunteer');
    }

    public function test_registration_page_loads(): void
    {
        $this->get('/register')->assertOk()->assertSee('Volunteer registration');
    }

    public function test_the_old_thanks_page_is_gone(): void
    {
        $this->get('/thanks')->assertNotFound();
    }

    public function test_a_volunteer_can_register_with_valid_data(): void
    {
        $test = Livewire::test(RegisterVolunteer::class);

        foreach ($this->validPayload() as $field => $value) {
            $test->set($field, $value);
        }

        $test->call('save')->assertSet('registrationId', Volunteer::first()?->registration_id)
            ->assertSee('Log in to your profile');

        $this->assertDatabaseCount('volunteers', 1);

        $volunteer = Volunteer::first();
        $this->assertSame('Anitha', $volunteer->first_name);
        $this->assertSame('active', $volunteer->status);
        $this->assertNotEmpty($volunteer->registration_id);
        $this->assertNull($volunteer->dob);
        $this->assertTrue(password_verify('secret123', $volunteer->password));
    }

    public function test_registration_requires_core_fields(): void
    {
        Livewire::test(RegisterVolunteer::class)
            ->call('save')
            ->assertHasErrors(['first_name', 'last_name', 'blood_group', 'days', 'interests']);

        $this->assertDatabaseCount('volunteers', 0);
    }

    public function test_registration_rejects_an_invalid_blood_group(): void
    {
        Livewire::test(RegisterVolunteer::class)
            ->set('blood_group', 'Z+')
            ->call('save')
            ->assertHasErrors('blood_group');
    }

    private function validPayload(): array
    {
        return [
            'first_name' => 'Anitha', 'last_name' => 'K', 'email' => 'anitha@example.com',
            'blood_group' => 'O+', 'contact_no' => '9000000000', 'whatsapp_no' => '9000000000',
            'qualification' => 'B.E.', 'occupation' => 'Engineer',
            'address1' => '12 Main Street', 'city' => 'Tenkasi', 'state' => 'Tamil Nadu', 'zip' => '627811',
            'donate' => 'Yes', 'days' => ['Saturday', 'Sunday'],
            'interests' => ['Education', 'Environment'], 'motto' => 'Give back to my hometown.',
            'consent' => true, 'terms' => true,
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ];
    }
}
