@extends('layouts.app')
@section('title', 'Teacher dashboard')
@section('content')
<h1>Teacher overview</h1>
<div class="grid">
    <div class="card"><h3>Students</h3><div class="num">{{ $studentCount }}</div></div>
    <div class="card"><h3>Submissions to grade</h3><div class="num {{ $toGrade ? 'pill-warn':'' }}">{{ $toGrade }}</div></div>
    <div class="card"><h3>Exams (next 14 days)</h3><div class="num">{{ $upcomingExams->count() }}</div></div>
</div>
<div class="card" style="margin-top:18px">
    <h3 style="color:var(--muted)">Upcoming exams</h3>
    <table>
        <thead><tr><th>Date</th><th>Subject</th><th>Exam</th><th>Class</th></tr></thead>
        <tbody>
        @forelse($upcomingExams as $e)
            <tr><td>{{ $e->exam_date->format('d M') }}</td><td>{{ $e->subject->name }}</td><td>{{ $e->name }}</td><td>{{ $e->schoolClass->label }}</td></tr>
        @empty
            <tr><td colspan="4" style="color:var(--muted)">Nothing scheduled.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
