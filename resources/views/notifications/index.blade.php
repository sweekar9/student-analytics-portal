@extends('layouts.app')
@section('title', 'Alerts')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center">
    <h1>Alerts</h1>
    <form method="POST" action="{{ route('notifications.read') }}">
        @csrf
        <button class="btn secondary">Mark all read</button>
    </form>
</div>
@forelse($notifications as $n)
    <div class="card" style="margin-bottom:12px;border-left:3px solid {{ $n->read_at ? 'var(--line)' : 'var(--accent)' }}">
        <div style="display:flex;justify-content:space-between">
            <strong>{{ $n->data['title'] ?? 'Notification' }}</strong>
            <span style="color:var(--muted);font-size:12px">{{ $n->created_at->diffForHumans() }}</span>
        </div>
        <div style="color:var(--muted);margin-top:4px">{{ $n->data['message'] ?? '' }}</div>
    </div>
@empty
    <p style="color:var(--muted)">No alerts yet. Run the alert commands or the scheduler to generate them.</p>
@endforelse
@endsection
