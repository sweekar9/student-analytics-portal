@extends('layouts.app')
@section('title', 'Assignments')
@section('content')
<h1>Assignments</h1>
@forelse($students as $student)
    <div class="card" style="margin-bottom:16px">
        <h2 style="margin:0 0 10px;font-size:18px">{{ $student->name }}</h2>
        <table>
            <thead><tr><th>Assignment</th><th>Subject</th><th>Status</th><th>Points</th><th></th></tr></thead>
            <tbody>
            @forelse($student->submissions as $sub)
                <tr>
                    <td>{{ $sub->assignment->title }}</td>
                    <td>{{ $sub->assignment->subject->name }}</td>
                    <td class="{{ $sub->status === 'missing' ? 'pill-bad' : ($sub->status === 'graded' ? 'pill-ok' : 'pill-warn') }}">{{ ucfirst($sub->status) }}</td>
                    <td>{{ $sub->points !== null ? $sub->points.' / '.$sub->assignment->max_points : '—' }}</td>
                    <td>
                        @if(auth()->user()->isStudent() && in_array($sub->status, ['pending','missing']))
                            <form class="inline" method="POST" action="{{ route('assignments.submit', $sub) }}">
                                @csrf
                                <button class="btn secondary" style="padding:4px 10px">Submit</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="color:var(--muted)">No assignments.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@empty
    <p style="color:var(--muted)">No student records visible.</p>
@endforelse
@endsection
