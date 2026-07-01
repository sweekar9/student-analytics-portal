<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Analytics Portal')</title>
    <style>
        :root { --bg:#0f172a; --panel:#1e293b; --muted:#94a3b8; --text:#e2e8f0;
                --accent:#38bdf8; --ok:#34d399; --warn:#fbbf24; --bad:#f87171; --line:#334155; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:system-ui,Segoe UI,Roboto,sans-serif; background:var(--bg); color:var(--text); }
        header { display:flex; align-items:center; justify-content:space-between;
                 padding:14px 22px; background:var(--panel); border-bottom:1px solid var(--line); }
        header .brand { font-weight:700; }
        header nav a { color:var(--muted); text-decoration:none; margin-left:18px; font-size:14px; }
        header nav a:hover, header nav a.active { color:var(--accent); }
        main { max-width:1100px; margin:0 auto; padding:26px 22px; }
        .badge { font-size:12px; padding:2px 8px; border-radius:99px; background:#0b3a4a; color:var(--accent); }
        .grid { display:grid; gap:16px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); }
        .card { background:var(--panel); border:1px solid var(--line); border-radius:12px; padding:18px; }
        .card h3 { margin:0 0 6px; font-size:13px; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:.04em; }
        .card .num { font-size:30px; font-weight:700; }
        table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:10px 12px; border-bottom:1px solid var(--line); font-size:14px; }
        th { color:var(--muted); font-weight:600; }
        .btn { display:inline-block; background:var(--accent); color:#04222e; text-decoration:none;
               padding:8px 14px; border-radius:8px; border:0; font-weight:600; cursor:pointer; font-size:14px; }
        .btn.secondary { background:transparent; color:var(--accent); border:1px solid var(--accent); }
        .pill-ok{color:var(--ok)} .pill-warn{color:var(--warn)} .pill-bad{color:var(--bad)}
        form.inline { display:inline; }
        .flash { padding:10px 14px; border-radius:8px; margin-bottom:16px; background:#0b3a2e; color:var(--ok); }
        input,select { background:#0b1220; border:1px solid var(--line); color:var(--text); padding:9px 11px; border-radius:8px; width:100%; }
        label { font-size:13px; color:var(--muted); display:block; margin:12px 0 5px; }
        .err { color:var(--bad); font-size:13px; margin-top:6px; }
    </style>
    @stack('head')
</head>
<body>
@auth
    <header>
        <div class="brand">📊 Student Analytics <span class="badge">{{ ucfirst(auth()->user()->role->name ?? 'user') }}</span></div>
        <nav>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('attendance.index') }}">Attendance</a>
            <a href="{{ route('assignments.index') }}">Assignments</a>
            <a href="{{ route('exams.index') }}">Exams</a>
            <a href="{{ route('reports.index') }}">Reports</a>
            <a href="{{ route('notifications.index') }}">Alerts</a>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn secondary" style="padding:4px 10px">Logout</button>
            </form>
        </nav>
    </header>
@endauth
<main>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
