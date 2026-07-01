@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
<h1>Attendance</h1>
<form method="GET" action="{{ route('attendance.index') }}" style="display:flex;gap:12px;align-items:end;max-width:520px">
    <div style="flex:1"><label>Class</label>
        <select name="class_id" onchange="this.form.submit()">
            @foreach($classes as $c)
                <option value="{{ $c->id }}" @selected($c->id == $classId)>{{ $c->label }}</option>
            @endforeach
        </select>
    </div>
    <div style="flex:1"><label>Date</label>
        <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()">
    </div>
</form>

<form method="POST" action="{{ route('attendance.store') }}" style="margin-top:18px">
    @csrf
    <input type="hidden" name="class_id" value="{{ $classId }}">
    <input type="hidden" name="date" value="{{ $date }}">
    <div class="card" style="padding:0;overflow:hidden">
        <table>
            <thead><tr><th>Roll</th><th>Student</th><th>Status</th></tr></thead>
            <tbody>
            @forelse($roster as $s)
                <tr>
                    <td>{{ $s->roll_no }}</td>
                    <td>{{ $s->name }}</td>
                    <td>
                        <select name="status[{{ $s->id }}]" style="max-width:160px">
                            @foreach(['present','late','absent'] as $opt)
                                <option value="{{ $opt }}" @selected(($s->today ?? 'present') === $opt)>{{ ucfirst($opt) }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" style="color:var(--muted)">No students in this class.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($roster->isNotEmpty())
        <button class="btn" style="margin-top:14px">Save attendance</button>
    @endif
</form>
@endsection
