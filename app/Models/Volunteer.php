<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;

class Volunteer extends Authenticatable implements FilamentUser, HasName
{
    use LogsActivity;

    protected $fillable = [
        'registration_id', 'first_name', 'last_name', 'dob', 'email', 'password', 'blood_group', 'contact_no', 'whatsapp_no',
        'qualification', 'occupation', 'address1', 'address2', 'city', 'state', 'zip',
        'donate', 'days', 'interests', 'motto', 'travel_km', 'preferred_locations',
        'instagram', 'facebook', 'twitter', 'linkedin', 'social_repost', 'photo', 'status',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'days' => 'array',
            'interests' => 'array',
            'preferred_locations' => 'array',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Volunteer $volunteer) {
            if (empty($volunteer->registration_id)) {
                $volunteer->registration_id = 'VT-'.strtoupper(Str::random(8));
            }
            $volunteer->status ??= 'active';
        });
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class)->latest('check_in_at');
    }

    public function openAttendance(): ?Attendance
    {
        return $this->attendances()->whereNull('check_out_at')->first();
    }

    public function totalHours(): float
    {
        return round($this->attendances->sum(fn (Attendance $a) => $a->hours()), 2);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /** Audit trail: record changes to personal fields only. Passwords are never logged. */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('volunteer_changes')
            ->logOnly(['registration_id', 'first_name', 'last_name', 'email', 'contact_no', 'whatsapp_no',
                'blood_group', 'city', 'state', 'donate', 'days', 'interests', 'status'])
            ->logOnlyDirty();
    }

    /** Volunteers may only sign in to the volunteer panel, never the admin panel. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'volunteer';
    }

    public function getFilamentName(): string
    {
        return $this->full_name;
    }
}
