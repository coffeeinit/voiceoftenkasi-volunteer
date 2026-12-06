<?php

namespace App\Services\Reports;

use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\LazyCollection;

/** Volunteer lists for Excel and PDF. Uses only the fields a list needs. */
class VolunteerExport
{
    /**
     * @param  Collection<int, Volunteer>|null  $volunteers  null means everyone
     */
    public static function rows(?Collection $volunteers = null): LazyCollection
    {
        $query = $volunteers ?? null;

        $source = $query
            ? $query->loadMissing('attendances')
            : Volunteer::query()->with('attendances')->orderBy('registration_id')->lazy(200);

        return LazyCollection::make($source)->map(fn (Volunteer $v) => [
            'Registration ID' => $v->registration_id,
            'Name' => $v->full_name,
            'Email' => $v->email,
            'Contact' => $v->contact_no,
            'WhatsApp' => $v->whatsapp_no,
            'Blood group' => $v->blood_group,
            'City' => $v->city,
            'State' => $v->state,
            'PIN' => $v->zip,
            'Status' => $v->status,
            'Available days' => implode(', ', $v->days ?? []),
            'Interests' => implode(', ', $v->interests ?? []),
            'Hours (all time)' => $v->totalHours(),
            'Registered' => $v->created_at?->format('Y-m-d'),
        ]);
    }

    /** @param  Collection<int, Volunteer>  $volunteers */
    public static function pdf(Collection $volunteers): string
    {
        $volunteers->loadMissing('attendances');

        return Pdf::loadView('admin.pdf.volunteers', [
            'volunteers' => $volunteers,
            'generatedAt' => now(),
        ])->output();
    }
}
