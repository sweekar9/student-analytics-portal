@extends('layouts.app')
@section('title', 'Admin dashboard')
@section('content')
<h1>Administrator overview</h1>
<div class="grid">
    <div class="card"><h3>Students</h3><div class="num">{{ $studentCount }}</div></div>
    <div class="card"><h3>Classes</h3><div class="num">{{ $classCount }}</div></div>
    <div class="card"><h3>Exams</h3><div class="num">{{ $examCount }}</div></div>
    <div class="card"><h3>Avg attendance</h3><div class="num {{ $avgAttendance < 75 ? 'pill-bad':'pill-ok' }}">{{ $avgAttendance }}%</div></div>
</div>
<div class="card" style="margin-top:18px">
    <h3 style="color:var(--muted)">Average score by subject</h3>
    <canvas id="subjects" height="90"></canvas>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('subjects'), {
    type: 'bar',
    data: {
        labels: @json($subjectLabels),
        datasets: [{ label:'Avg %', data:@json($subjectAverages), backgroundColor:'#38bdf8' }]
    },
    options: { scales:{ y:{min:0,max:100,ticks:{color:'#94a3b8'},grid:{color:'#1e293b'}},
                        x:{ticks:{color:'#94a3b8'},grid:{color:'#1e293b'}} },
               plugins:{ legend:{labels:{color:'#e2e8f0'}} } }
});
</script>
@endpush
