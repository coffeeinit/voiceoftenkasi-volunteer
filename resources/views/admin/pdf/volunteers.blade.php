<!doctype html>
<html><head><meta charset="utf-8">@include('admin.pdf._style')</head>
<body>
<h1>Volunteers</h1>
<div class="muted">{{ $volunteers->count() }} volunteer(s) · Generated {{ $generatedAt->format('d M Y, h:i A') }}</div>

<h2>List</h2>
<table class="list">
    <thead>
        <tr>
            <th>ID</th><th>Name</th><th>Contact</th><th>City</th><th>Blood</th><th>Status</th><th class="right">Hours</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($volunteers as $v)
        <tr>
            <td>{{ $v->registration_id }}</td>
            <td>{{ $v->full_name }}</td>
            <td>{{ $v->contact_no }}</td>
            <td>{{ $v->city }}</td>
            <td>{{ $v->blood_group }}</td>
            <td>{{ ucfirst($v->status) }}</td>
            <td class="right">{{ $v->totalHours() }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<div class="footer">Confidential personal data. Handle under the organisation's data protection rules.</div>
</body></html>
