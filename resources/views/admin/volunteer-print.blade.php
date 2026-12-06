<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $volunteer->full_name }} · {{ $volunteer->registration_id }}</title>
    <style>
        body { font: 14px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #111; margin: 0; background: #f4f4f5; }
        .sheet { max-width: 800px; margin: 24px auto; background: #fff; padding: 32px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        h1 { font-size: 22px; margin: 0 0 4px; }
        .muted { color: #555; }
        h2 { font-size: 15px; margin: 24px 0 8px; border-bottom: 1px solid #e4e4e7; padding-bottom: 4px; }
        dl { display: grid; grid-template-columns: 180px 1fr; gap: 6px 16px; margin: 0; }
        dt { color: #555; }
        dd { margin: 0; font-weight: 500; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 6px 4px; border-bottom: 1px solid #eee; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        .qr { width: 120px; height: 120px; }
        .actions { margin-bottom: 16px; }
        button { background: #1d4ed8; color: #fff; border: 0; padding: 8px 14px; border-radius: 6px; font: inherit; cursor: pointer; }
        .confidential { margin-top: 28px; font-size: 12px; color: #555; }
        @media print {
            body { background: #fff; }
            .sheet { box-shadow: none; margin: 0; max-width: none; border-radius: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<div class="sheet">
    <div class="actions"><button type="button" onclick="window.print()">Print</button></div>

    <div class="top">
        <div>
            <h1>{{ $volunteer->full_name }}</h1>
            <div class="muted">Registration ID: <strong>{{ $volunteer->registration_id }}</strong> · {{ $volunteer->status === 'active' ? 'Active' : 'Inactive' }}</div>
            <div class="muted">Registered {{ $volunteer->created_at?->format('d M Y') }}</div>
        </div>
        <img class="qr" src="{{ route('volunteers.qr', $volunteer) }}" alt="QR code">
    </div>

    <h2>Contact</h2>
    <dl>
        <dt>Email</dt><dd>{{ $volunteer->email ?: '—' }}</dd>
        <dt>Contact number</dt><dd>{{ $volunteer->contact_no }}</dd>
        <dt>WhatsApp</dt><dd>{{ $volunteer->whatsapp_no }}</dd>
    </dl>

    <h2>Personal</h2>
    <dl>
        <dt>Date of birth</dt><dd>{{ $volunteer->dob?->format('d M Y') ?: '—' }}</dd>
        <dt>Blood group</dt><dd>{{ $volunteer->blood_group }}</dd>
        <dt>Willing to donate blood</dt><dd>{{ $volunteer->donate }}</dd>
        <dt>Qualification</dt><dd>{{ $volunteer->qualification }}</dd>
        <dt>Occupation</dt><dd>{{ $volunteer->occupation }}</dd>
    </dl>

    <h2>Address</h2>
    <dl>
        <dt>Address</dt>
        <dd>{{ $volunteer->address1 }}@if ($volunteer->address2), {{ $volunteer->address2 }}@endif</dd>
        <dt>City, state, PIN</dt><dd>{{ $volunteer->city }}, {{ $volunteer->state }} {{ $volunteer->zip }}</dd>
    </dl>

    <h2>Availability</h2>
    <dl>
        <dt>Available days</dt><dd>{{ implode(', ', $volunteer->days ?? []) }}</dd>
        <dt>Interests</dt><dd>{{ implode(', ', $volunteer->interests ?? []) }}</dd>
        <dt>Travel distance</dt><dd>{{ $volunteer->travel_km ? $volunteer->travel_km.' km' : '—' }}</dd>
        <dt>Why volunteer</dt><dd style="font-weight:400">{{ $volunteer->motto }}</dd>
    </dl>

    <h2>Attendance</h2>
    <p class="muted" style="margin-top:0">Total hours contributed: <strong>{{ $totalHours }} h</strong></p>
    <table>
        <thead><tr><th>Day type</th><th>Checked in</th><th>Checked out</th><th>Hours</th></tr></thead>
        <tbody>
        @forelse ($volunteer->attendances as $attendance)
            <tr>
                <td>{{ ucfirst($attendance->day_type) }}</td>
                <td>{{ $attendance->check_in_at->format('d M Y, h:i A') }}</td>
                <td>{{ $attendance->check_out_at?->format('d M Y, h:i A') ?? 'Still checked in' }}</td>
                <td>{{ $attendance->hours() }} h</td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">No attendance recorded.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="confidential">
        Confidential. Personal data of a volunteer, printed on {{ now()->format('d M Y, h:i A') }} by {{ auth()->user()?->name ?? 'an administrator' }}.
        Handle under the organisation's data protection rules.
    </p>
</div>
</body>
</html>
