@extends('layouts.app')
@section('title', 'Assignments')
@section('content')
<h1>Assignments</h1>
<div class="card" style="padding:0;overflow:hidden">
<table>
    <thead><tr><th>Title</th><th>Class</th><th>Subject</th><th>Due</th><th>Submitted</th><th>Missing</th></tr></thead>
    <tbody>
    @forelse($assignments as $a)
        <tr>
            <td>{{ $a->title }}</td>
            <td>{{ $a->schoolClass->label }}</td>
            <td>{{ $a->subject->name }}</td>
            <td>{{ $a->due_date->format('d M Y') }}</td>
            <td class="pill-ok">{{ $a->submitted_count }}</td>
            <td class="{{ $a->missing_count ? 'pill-bad' : '' }}">{{ $a->missing_count }}</td>
        </tr>
    @empty
        <tr><td colspan="6" style="color:var(--muted)">No assignments yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
