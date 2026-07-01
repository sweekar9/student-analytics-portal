@extends('layouts.app')
@section('title', 'Report card')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center">
    <a href="{{ route('reports.index') }}" style="color:var(--accent);font-size:13px">&larr; All report cards</a>
    <div>
        <a class="btn secondary" href="{{ route('reports.download', $student) }}">Download CSV</a>
        <button class="btn" onclick="window.print()">Print / PDF</button>
    </div>
</div>

<div class="card" style="margin-top:16px">
    <h1 style="margin:0">{{ $student->name }}</h1>
    <p style="color:var(--muted);margin:4px 0 0">
        {{ optional($student->schoolClass)->label }} · Admission #{{ $student->admission_no }}
    </p>

    <div class="grid" style="margin:18px 0">
        <div class="card"><h3>Attendance</h3><div class="num {{ $attendanceRate < 75 ? 'pill-bad':'pill-ok' }}">{{ $attendanceRate }}%</div></div>
        <div class="card"><h3>Overall average</h3><div class="num">{{ $overallAvg !== null ? $overallAvg.'%' : '—' }}</div></div>
        <div class="card"><h3>Assignments done</h3><div class="num pill-ok">{{ $assignmentsDone }}</div></div>
        <div class="card"><h3>Assignments missing</h3><div class="num {{ $assignmentsMissing ? 'pill-bad':'' }}">{{ $assignmentsMissing }}</div></div>
    </div>

    <h3 style="color:var(--muted)">Performance trend</h3>
    <div style="background:#0b1220;border-radius:10px;padding:12px"><canvas id="trend" height="110"></canvas></div>

    <h3 style="color:var(--muted);margin-top:22px">Exam results</h3>
    <table>
        <thead><tr><th>Subject</th><th>Exam</th><th>Marks</th><th>%</th></tr></thead>
        <tbody>
        @forelse($examRows as $row)
            <tr><td>{{ $row[0] }}</td><td>{{ $row[1] }}</td><td>{{ $row[2] }} / {{ $row[3] }}</td><td>{{ $row[4] }}</td></tr>
        @empty
            <tr><td colspan="4" style="color:var(--muted)">No exam results.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const points = @json($timeline);
    if (points.length) {
        new Chart(document.getElementById('trend'), {
            type: 'line',
            data: {
                labels: points.map(p => p.label),
                datasets: [{
                    label: 'Score %',
                    data: points.map(p => p.value),
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56,189,248,.15)',
                    fill: true, tension: .3, pointRadius: 4
                }]
            },
            options: {
                scales: { y: { min: 0, max: 100, ticks:{color:'#94a3b8'}, grid:{color:'#1e293b'} },
                          x: { ticks:{color:'#94a3b8'}, grid:{color:'#1e293b'} } },
                plugins: { legend: { labels: { color:'#e2e8f0' } } }
            }
        });
    }
</script>
@endpush
