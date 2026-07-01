@extends('layouts.app')
@section('title', ucfirst('student').' Dashboard')
@section('content')
    <h1>{{ ucfirst(auth()->user()->name) }} · student dashboard</h1>
    <p style="color:var(--muted)">Role-based landing page. Data widgets are wired up in later modules.</p>
    <div class="grid">
        <div class="card"><h3>Role</h3><div class="num" style="font-size:20px">student</div></div>
        <div class="card"><h3>Access</h3><div style="font-size:14px;color:var(--muted)">Scoped by role-based middleware</div></div>
    </div>
@endsection
