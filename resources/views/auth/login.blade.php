@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
<div style="max-width:380px;margin:6vh auto">
    <div class="card">
        <h2 style="margin-top:0">Sign in</h2>
        <p style="color:var(--muted);font-size:14px;margin-top:-6px">Student Performance Analytics Portal</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" autofocus required>
            @error('email')<div class="err">{{ $message }}</div>@enderror
            <label>Password</label>
            <input type="password" name="password" required>
            <label style="display:flex;align-items:center;gap:8px;margin-top:14px">
                <input type="checkbox" name="remember" style="width:auto"> Remember me
            </label>
            <button class="btn" style="width:100%;margin-top:18px">Sign in</button>
        </form>
    </div>
    <p style="color:var(--muted);font-size:12px;text-align:center;margin-top:14px">
        Demo accounts are listed in the README.
    </p>
</div>
@endsection
