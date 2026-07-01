@extends('layouts.app')
@section('title', 'Exam results')
@section('content')
<h1>Exam results</h1>
@forelse($students as $student)
    <div class="card" style="margin-bottom:16px">
        <h2 style="margin:0 0 10px;font-size:18px">{{ $student->name }}</h2>
        <table>
            <thead><tr><th>Exam</th><th>Subject</th><th>Marks</th><th>%</th></tr></thead>
            <tbody>
            @forelse($student->examResults as $r)
                <tr>
                    <td>{{ $r->exam->name }}</td>
                    <td>{{ $r->exam->subject->name }}</td>
                    <td>{{ $r->marks_obtained }} / {{ $r->exam->max_marks }}</td>
                    <td class="{{ $r->percentage() < 40 ? 'pill-bad' : 'pill-ok' }}">{{ $r->percentage() }}%</td>
                </tr>
            @empty
                <tr><td colspan="4" style="color:var(--muted)">No results yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@empty
    <p style="color:var(--muted)">No student records visible.</p>
@endforelse
@endsection
