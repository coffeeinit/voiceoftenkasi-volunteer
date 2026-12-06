<?php

namespace App\Livewire;

use App\Http\Requests\StoreVolunteerRequest;
use App\Models\Volunteer;
use App\Notifications\VolunteerWelcome;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.public')]
#[Title('Volunteer registration · Voice of Tenkasi')]
class RegisterVolunteer extends Component
{
    use WithFileUploads;

    public const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    public const INTERESTS = [
        'Awareness Programs', 'Children Welfare', 'Community Development', 'Disaster Relief',
        'Education', 'Elderly Care', 'Environment', 'Healthcare',
    ];

    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

    /** Optional fields: an empty input is stored as NULL, not ''. */
    private const OPTIONAL_FIELDS = [
        'dob', 'email', 'address2', 'travel_km', 'instagram', 'facebook', 'twitter', 'linkedin',
    ];

    public string $first_name = '';
    public string $last_name = '';
    public ?string $dob = null;
    public ?string $email = null;
    public string $blood_group = '';
    public string $contact_no = '';
    public string $whatsapp_no = '';
    public string $qualification = '';
    public string $occupation = '';
    public string $address1 = '';
    public ?string $address2 = null;
    public string $city = '';
    public string $state = '';
    public string $zip = '';
    public string $donate = '';
    public array $days = [];
    public array $interests = [];
    public string $motto = '';
    public ?string $travel_km = null;
    public ?string $instagram = null;
    public ?string $facebook = null;
    public ?string $twitter = null;
    public ?string $linkedin = null;
    public $photo = null;
    public ?string $registrationId = null;
    public bool $consent = false;
    public bool $terms = false;
    public string $password = '';
    public string $password_confirmation = '';

    /** Reuse the same rules as the original form request, so nothing is weakened. */
    protected function rules(): array
    {
        return (new StoreVolunteerRequest)->rules();
    }

    public function save(): void
    {
        foreach (self::OPTIONAL_FIELDS as $field) {
            if ($this->{$field} === '') {
                $this->{$field} = null;
            }
        }

        $data = $this->validate();

        unset($data['consent'], $data['terms'], $data['password_confirmation'], $data['photo']);

        if ($this->photo) {
            $data['photo'] = $this->photo->store('volunteers', 'local');
        }

        // The Volunteer model hashes `password` through its `hashed` cast.
        $volunteer = Volunteer::create($data);

        // Welcome email. A mail or queue problem must never block the registration itself.
        if ($volunteer->email) {
            try {
                $volunteer->notify(new VolunteerWelcome($volunteer->registration_id));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Stay on this page and show the ID. Clear the password fields first.
        $this->registrationId = $volunteer->registration_id;
        $this->reset('password', 'password_confirmation', 'photo');
    }

    public function render(): View
    {
        return view('livewire.register-volunteer', [
            'days' => self::DAYS,
            'interests' => self::INTERESTS,
            'bloodGroups' => self::BLOOD_GROUPS,
        ]);
    }
}
