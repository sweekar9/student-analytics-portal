@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
<h1>Attendance history</h1>
@forelse($students as $student)
    <div class="card" style="margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h2 style="margin:0;font-size:18px">{{ $student->name }}</h2>
            @php $rate = $student->attendanceRate(); @endphp
            <span class="{{ $rate < 75 ? 'pill-bad' : 'pill-ok' }}" style="font-weight:700">{{ $rate }}%</span>
        </div>
        <table style="margin-top:12px">
            <thead><tr><th>Date</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($student->attendances as $a)
                <tr>
                    <td>{{ $a->date->format('D, d M Y') }}</td>
                    <td class="{{ $a->status === 'absent' ? 'pill-bad' : ($a->status === 'late' ? 'pill-warn' : 'pill-ok') }}">{{ ucfirst($a->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="2" style="color:var(--muted)">No attendance recorded yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@empty
    <p style="color:var(--muted)">No student records are visible to your account.</p>
@endforelse
@endsection
