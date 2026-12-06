<!doctype html>
<html><head><meta charset="utf-8">@include('admin.pdf._style')</head>
<body>
<table width="100%"><tr>
    <td>
        <h1>{{ $volunteer->full_name }}</h1>
        <div class="muted">Registration ID: <b>{{ $volunteer->registration_id }}</b> · {{ $volunteer->status === 'active' ? 'Active' : 'Inactive' }}</div>
        <div class="muted">Registered {{ $volunteer->created_at?->format('d M Y') }} · Total hours: <b>{{ $totalHours }} h</b></div>
    </td>
    <td class="right" width="110">
        @if ($photo)<img src="{{ $photo }}" width="80" height="80" alt="">@endif
        @if ($qr)<img src="{{ $qr }}" width="80" height="80" alt="QR code">@endif
    </td>
</tr></table>

<h2>Contact</h2>
<table class="kv">
    <tr><td class="k">Email</td><td>{{ $volunteer->email ?: '—' }}</td></tr>
    <tr><td class="k">Contact number</td><td>{{ $volunteer->contact_no }}</td></tr>
    <tr><td class="k">WhatsApp</td><td>{{ $volunteer->whatsapp_no }}</td></tr>
</table>

<h2>Personal</h2>
<table class="kv">
    <tr><td class="k">Date of birth</td><td>{{ $volunteer->dob?->format('d M Y') ?: '—' }}</td></tr>
    <tr><td class="k">Blood group</td><td>{{ $volunteer->blood_group }}</td></tr>
    <tr><td class="k">Willing to donate blood</td><td>{{ $volunteer->donate }}</td></tr>
    <tr><td class="k">Qualification</td><td>{{ $volunteer->qualification }}</td></tr>
    <tr><td class="k">Occupation</td><td>{{ $volunteer->occupation }}</td></tr>
</table>

<h2>Address</h2>
<table class="kv">
    <tr><td class="k">Address</td><td>{{ $volunteer->address1 }}@if ($volunteer->address2), {{ $volunteer->address2 }}@endif</td></tr>
    <tr><td class="k">City, state, PIN</td><td>{{ $volunteer->city }}, {{ $volunteer->state }} {{ $volunteer->zip }}</td></tr>
</table>

<h2>Availability</h2>
<table class="kv">
    <tr><td class="k">Available days</td><td>{{ implode(', ', $volunteer->days ?? []) }}</td></tr>
    <tr><td class="k">Interests</td><td>{{ implode(', ', $volunteer->interests ?? []) }}</td></tr>
    <tr><td class="k">Travel distance</td><td>{{ $volunteer->travel_km ? $volunteer->travel_km.' km' : '—' }}</td></tr>
    <tr><td class="k">Why volunteer</td><td>{{ $volunteer->motto }}</td></tr>
</table>

<h2>Attendance</h2>
<table class="list">
    <thead><tr><th>Day type</th><th>Checked in</th><th>Checked out</th><th class="right">Hours</th></tr></thead>
    <tbody>
    @forelse ($volunteer->attendances as $attendance)
        <tr>
            <td>{{ ucfirst($attendance->day_type) }}</td>
            <td>{{ $attendance->check_in_at->format('d M Y, h:i A') }}</td>
            <td>{{ $attendance->check_out_at?->format('d M Y, h:i A') ?? 'Still checked in' }}</td>
            <td class="right">{{ $attendance->hours() }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="muted">No attendance recorded.</td></tr>
    @endforelse
    </tbody>
</table>

<div class="footer">
    Confidential personal data. Generated {{ $generatedAt->format('d M Y, h:i A') }}. Handle under the organisation's data protection rules.
</div>
</body></html>
