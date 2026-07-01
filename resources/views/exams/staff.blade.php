@extends('layouts.app')
@section('title', 'Exams')
@section('content')
<h1>Exams &amp; analysis</h1>
<div class="card" style="padding:0;overflow:hidden">
<table>
    <thead><tr><th>Exam</th><th>Class</th><th>Subject</th><th>Date</th><th>Results</th><th>Average</th><th></th></tr></thead>
    <tbody>
    @forelse($exams as $e)
        <tr>
            <td>{{ $e->name }}</td>
            <td>{{ $e->schoolClass->label }}</td>
            <td>{{ $e->subject->name }}</td>
            <td>{{ $e->exam_date->format('d M Y') }}</td>
            <td>{{ $e->results_count }}</td>
            <td>{{ $e->average }} / {{ $e->max_marks }}</td>
            <td><a class="btn secondary" style="padding:4px 10px" href="{{ route('exams.show', $e) }}">Analyze</a></td>
        </tr>
    @empty
        <tr><td colspan="7" style="color:var(--muted)">No exams recorded.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
