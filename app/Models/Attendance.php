<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'volunteer_id', 'day_type', 'check_in_at', 'check_out_at', 'source', 'logged_by_user_id', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'check_in_at' => 'datetime',
            'check_out_at' => 'datetime',
        ];
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function loggedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by_user_id');
    }

    public function isOpen(): bool
    {
        return is_null($this->check_out_at);
    }

    /**
     * Hours contributed by this session. An open session (still checked in) counts
     * up to "now" so a live total can be shown without closing it.
     */
    public function hours(): float
    {
        $end = $this->check_out_at ?? now();

        return round($this->check_in_at->diffInSeconds($end) / 3600, 2);
    }
}
