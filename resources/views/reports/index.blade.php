@extends('layouts.app')
@section('title', 'Report cards')
@section('content')
<h1>Report cards</h1>
<div class="card" style="padding:0;overflow:hidden">
<table>
    <thead><tr><th>Student</th><th>Class</th><th>Attendance</th><th></th></tr></thead>
    <tbody>
    @forelse($students as $s)
        <tr>
            <td>{{ $s->name }}</td>
            <td>{{ optional($s->schoolClass)->label }}</td>
            @php $rate = $s->attendanceRate(); @endphp
            <td class="{{ $rate < 75 ? 'pill-bad' : 'pill-ok' }}">{{ $rate }}%</td>
            <td><a class="btn secondary" style="padding:4px 10px" href="{{ route('reports.show', $s) }}">View card</a></td>
        </tr>
    @empty
        <tr><td colspan="4" style="color:var(--muted)">No student records visible.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
