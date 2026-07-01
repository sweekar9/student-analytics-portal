@extends('layouts.app')
@section('title', 'Exam analysis')
@section('content')
<a href="{{ route('exams.index') }}" style="color:var(--accent);font-size:13px">&larr; All exams</a>
<h1>{{ $exam->name }} — {{ $exam->subject->name }}</h1>
<p style="color:var(--muted)">{{ $exam->schoolClass->label }} · {{ $exam->exam_date->format('d M Y') }} · out of {{ $exam->max_marks }}</p>

<div class="grid" style="margin-bottom:20px">
    <div class="card"><h3>Average</h3><div class="num">{{ $average }}</div></div>
    <div class="card"><h3>Highest</h3><div class="num pill-ok">{{ $highest }}</div></div>
    <div class="card"><h3>Lowest</h3><div class="num pill-bad">{{ $lowest }}</div></div>
    <div class="card"><h3>Passed (≥40%)</h3><div class="num">{{ $passCount }} / {{ $results->count() }}</div></div>
</div>

<div class="card" style="padding:0;overflow:hidden">
<table>
    <thead><tr><th>Rank</th><th>Student</th><th>Marks</th><th>%</th></tr></thead>
    <tbody>
    @foreach($results as $i => $r)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $r->student->name }}</td>
            <td>{{ $r->marks_obtained }}</td>
            <td class="{{ $r->percentage() < 40 ? 'pill-bad' : 'pill-ok' }}">{{ $r->percentage() }}%</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
