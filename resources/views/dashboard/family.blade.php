@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1>Performance overview</h1>
@forelse($students as $i => $student)
    <div class="card" style="margin-bottom:18px">
        <h2 style="margin:0 0 12px;font-size:18px">{{ $student->name }} <span style="color:var(--muted);font-size:13px">· {{ optional($student->schoolClass)->label }}</span></h2>
        <div class="grid">
            <div class="card"><h3>Attendance</h3><div class="num {{ $student->rate < 75 ? 'pill-bad':'pill-ok' }}">{{ $student->rate }}%</div></div>
            <div class="card"><h3>Overall average</h3><div class="num">{{ $student->overall !== null ? $student->overall.'%' : '—' }}</div></div>
            <div class="card"><h3>Missing work</h3><div class="num {{ $student->missing ? 'pill-bad':'' }}">{{ $student->missing }}</div></div>
        </div>
        <div style="background:#0b1220;border-radius:10px;padding:12px;margin-top:14px">
            <canvas id="trend{{ $i }}" height="90"></canvas>
        </div>
        <a class="btn secondary" style="margin-top:12px" href="{{ route('reports.show', $student) }}">Full report card</a>
    </div>
@empty
    <p style="color:var(--muted)">No student records are linked to your account.</p>
@endforelse
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const series = @json($students->pluck('trend'));
series.forEach((pts, i) => {
    const el = document.getElementById('trend' + i);
    if (!el || !pts.length) return;
    new Chart(el, {
        type:'line',
        data:{ labels: pts.map(p=>p.label),
               datasets:[{label:'Score %',data:pts.map(p=>p.value),borderColor:'#34d399',
                          backgroundColor:'rgba(52,211,153,.15)',fill:true,tension:.3,pointRadius:4}] },
        options:{ scales:{ y:{min:0,max:100,ticks:{color:'#94a3b8'},grid:{color:'#1e293b'}},
                           x:{ticks:{color:'#94a3b8'},grid:{color:'#1e293b'}} },
                  plugins:{ legend:{labels:{color:'#e2e8f0'}} } }
    });
});
</script>
@endpush
