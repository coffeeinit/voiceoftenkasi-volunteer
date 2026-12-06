<!doctype html>
<html><head><meta charset="utf-8">@include('admin.pdf._style')</head>
<body>
<h1>Attendance report</h1>
<div class="muted">Period: {{ $from->format('d M Y') }} to {{ $to->format('d M Y') }}</div>
<div class="muted">Total hours in period: <b>{{ $totalHours }} h</b> · Generated {{ $generatedAt->format('d M Y, h:i A') }}</div>

<h2>Hours by volunteer</h2>
<table class="list">
    <thead>
        <tr><th>ID</th><th>Name</th><th class="right">Completed sessions</th><th class="right">Hours</th></tr>
    </thead>
    <tbody>
    @forelse ($rows as $row)
        <tr>
            <td>{{ $row['registration_id'] }}</td>
            <td>{{ $row['name'] }}</td>
            <td class="right">{{ $row['sessions'] }}</td>
            <td class="right">{{ $row['hours'] }}</td>
        </tr>
    @empty
        <tr><td colspan="4" class="muted">No completed sessions in this period.</td></tr>
    @endforelse
    </tbody>
</table>

<p class="muted">Sessions still checked in are not counted until they are checked out.</p>
<div class="footer">Confidential personal data. Handle under the organisation's data protection rules.</div>
</body></html>
