{{-- layout = spolecna kostra vsech stranek (hlavicka, navigace, hlaska, css)
     ostatni sablony zacinaji @extends('layout') a obsah davaji do @section('content') --}}
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    {{-- na mobilu se stranka zobrazi v sirce displeje --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Akce</title>
    <style>
        /* barvy na jednom miste (tmavy motiv) */
        :root { --bg:#0b0c0e; --card:#131417; --line:#26272b; --text:#ece8df; --muted:#8c8a84; --ok:#7bd88f; --bad:#ff7a6b; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--text); font:16px/1.5 system-ui, -apple-system, sans-serif; }
        a { color:inherit; }
        .wrap { max-width:1000px; margin:0 auto; padding:24px 16px 64px; }

        /* navigace nahore */
        nav { display:flex; gap:16px; align-items:center; padding:12px 0 32px; flex-wrap:wrap; }
        nav .logo { font-weight:700; margin-right:auto; text-decoration:none; }
        nav a { color:var(--muted); text-decoration:none; } nav a:hover, nav .logo { color:var(--text); }

        h1 { font-size:clamp(28px, 5vw, 44px); letter-spacing:-.02em; margin:0 0 24px; line-height:1.1; }
        .muted { color:var(--muted); }

        /* tlacitka a formulare */
        .btn { display:inline-block; background:var(--text); color:var(--bg); border:0; border-radius:999px; padding:10px 18px; font:inherit; font-weight:600; text-decoration:none; cursor:pointer; }
        nav .btn { color:var(--bg); }
        .btn.ghost { background:none; color:var(--text); border:1px solid var(--line); }
        .btn.danger { background:none; color:var(--bad); border:1px solid var(--line); }
        input, select { width:100%; background:var(--card); color:var(--text); border:1px solid var(--line); border-radius:10px; padding:10px 12px; font:inherit; }
        label { display:block; margin-bottom:14px; } label span { display:block; font-size:14px; color:var(--muted); margin-bottom:4px; }
        .check { display:flex; gap:8px; align-items:center; } .check input { width:auto; }
        .error { color:var(--bad); font-size:14px; }

        /* hlaska po ulozeni */
        .flash { background:var(--card); border:1px solid var(--line); border-left:3px solid var(--ok); padding:12px 16px; border-radius:10px; margin-bottom:24px; }

        /* box (detail, formular) a mrizka karet */
        .box { background:var(--card); border:1px solid var(--line); border-radius:16px; padding:20px; margin-bottom:20px; }
        .actions { display:flex; gap:8px; flex-wrap:wrap; margin-top:16px; }
        .grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:16px; }
        .filters { display:grid; grid-template-columns:1fr 1fr auto; gap:12px; align-items:end; margin-bottom:24px; }
        .filters label { margin:0; }

        /* tabulka ve sprave (na mobilu jde posouvat do strany) */
        .table { overflow-x:auto; } table { width:100%; border-collapse:collapse; }
        th, td { text-align:left; padding:10px 8px; border-bottom:1px solid var(--line); white-space:nowrap; } th { color:var(--muted); font-weight:500; font-size:14px; }

        /* mobil: filtr pod sebe */
        @media (max-width:600px) { .filters { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <nav>
        <a class="logo" href="{{ route('home') }}">Akce</a>
        <a href="{{ route('home') }}">Program</a>
        <a href="{{ route('events.index') }}">Správa</a>
        <a class="btn" href="{{ route('events.create') }}">Nová akce</a>
    </nav>

    {{-- zelena hlaska, kdyz controller posle ->with('ok', '...') --}}
    @if (session('ok'))
        <div class="flash">{{ session('ok') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>
