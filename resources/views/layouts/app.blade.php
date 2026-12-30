<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('app.nav.dashboard')) &middot; {{ __('app.brand') }}</title>
    <style>
        :root {
            --brand: #0f766e;
            --brand-dark: #115e59;
            --bg: #f1f5f9;
            --card: #ffffff;
            --border: #e2e8f0;
            --text: #1e293b;
            --muted: #64748b;
            --danger: #dc2626;
            --warning: #d97706;
            --success: #16a34a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px;
            line-height: 1.5;
        }
        header.topbar {
            background: var(--brand);
            color: #fff;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 24px;
            height: 56px;
        }
        header.topbar .brand { font-weight: 700; font-size: 16px; }
        header.topbar nav { display: flex; gap: 18px; }
        header.topbar nav a {
            color: #d1fae5;
            text-decoration: none;
            padding: 4px 0;
            border-bottom: 2px solid transparent;
        }
        header.topbar nav a:hover, header.topbar nav a.active {
            color: #fff;
            border-bottom-color: #fff;
        }
        main { max-width: 1080px; margin: 24px auto; padding: 0 24px; }
        h1 { font-size: 22px; margin: 0 0 16px; }
        h2 { font-size: 16px; margin: 0 0 12px; }
        .page-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; gap: 12px; flex-wrap: wrap; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 20px; margin-bottom: 20px; }
        .grid { display: grid; gap: 16px; }
        .grid.cols-4 { grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        .stat .label { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .04em; }
        .stat .value { font-size: 26px; font-weight: 700; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--border); vertical-align: middle; }
        th { font-size: 12px; text-transform: uppercase; color: var(--muted); letter-spacing: .03em; }
        tr:last-child td { border-bottom: none; }
        .btn {
            display: inline-block; border: 1px solid transparent; background: var(--brand); color: #fff;
            padding: 8px 14px; border-radius: 8px; text-decoration: none; font-size: 13px; cursor: pointer;
        }
        .btn:hover { background: var(--brand-dark); }
        .btn.secondary { background: #fff; color: var(--text); border-color: var(--border); }
        .btn.secondary:hover { background: #f8fafc; }
        .btn.danger { background: #fff; color: var(--danger); border-color: #fecaca; }
        .btn.danger:hover { background: #fef2f2; }
        .btn.sm { padding: 5px 10px; font-size: 12px; }
        form.inline { display: inline; }
        .field { margin-bottom: 16px; }
        .field label { display: block; font-weight: 600; margin-bottom: 6px; font-size: 13px; }
        .field input, .field select, .field textarea {
            width: 100%; padding: 9px 11px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px;
            background: #fff; color: var(--text);
        }
        .field input:focus, .field select:focus, .field textarea:focus { outline: 2px solid var(--brand); border-color: var(--brand); }
        .field .error { color: var(--danger); font-size: 12px; margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 20px; }
        .form-grid .full { grid-column: 1 / -1; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
        .badge.green { background: #dcfce7; color: #166534; }
        .badge.red { background: #fee2e2; color: #991b1b; }
        .badge.amber { background: #fef3c7; color: #92400e; }
        .badge.gray { background: #e2e8f0; color: #475569; }
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .muted { color: var(--muted); }
        .empty { padding: 28px; text-align: center; color: var(--muted); }
        .actions { display: flex; gap: 8px; align-items: center; }
        .toolbar { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; flex-wrap: wrap; }
        .toolbar form { display: flex; gap: 8px; }
        .toolbar input[type=text] { padding: 8px 11px; border: 1px solid var(--border); border-radius: 8px; }
        .pagination { margin-top: 16px; }
        .pagination svg { width: 14px; height: 14px; }
        .lang-switch { display: inline-flex; border: 1px solid rgba(255,255,255,.5); border-radius: 8px; overflow: hidden; margin-inline-start: 8px; }
        .lang-switch a { color: #fff; text-decoration: none; padding: 5px 10px; font-size: 12px; }
        .lang-switch a.active { background: #fff; color: var(--brand); font-weight: 600; }
        html[dir="rtl"] body { font-family: "Segoe UI", Tahoma, "Noto Naskh Arabic", "Arial", sans-serif; }
        html[dir="rtl"] th, html[dir="rtl"] td { text-align: right; }
    </style>
</head>
<body>
    <header class="topbar">
        <span class="brand">&#128137; {{ __('app.brand') }}</span>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">{{ __('app.nav.dashboard') }}</a>
            <a href="{{ route('medicines.index') }}" class="{{ request()->routeIs('medicines.*') ? 'active' : '' }}">{{ __('app.nav.medicines') }}</a>
            <a href="{{ route('batches.index') }}" class="{{ request()->routeIs('batches.*') ? 'active' : '' }}">{{ __('app.nav.batches') }}</a>
            <a href="{{ route('movements.index') }}" class="{{ request()->routeIs('movements.*') ? 'active' : '' }}">{{ __('app.nav.movements') }}</a>
            <a href="{{ route('scan') }}" class="{{ request()->routeIs('scan') ? 'active' : '' }}">{{ __('app.nav.scan') }}</a>
        </nav>
        <div style="margin-inline-start: auto; display: flex; gap: 8px; align-items: center;">
            <a href="{{ route('scan') }}" class="btn sm" style="background: #0369a1">{{ __('app.action.scan') }}</a>
            <a href="{{ route('movements.sell') }}" class="btn sm" style="background: #b91c1c">{{ __('app.action.sell') }}</a>
            <a href="{{ route('movements.receive') }}" class="btn sm" style="background: #15803d">{{ __('app.action.receive') }}</a>
            <span class="lang-switch" title="{{ __('app.language') }}">
                <a href="{{ route('lang.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">English</a>
                <a href="{{ route('lang.switch', 'ar') }}" class="{{ app()->getLocale() === 'ar' ? 'active' : '' }}">العربية</a>
            </span>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="alert success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
