{{-- Hlavní šablona (layout): společná hlavička, styly a místo pro obsah stránek (@yield('content')). --}}
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    {{-- viewport je nutný pro responzivní zobrazení na mobilu --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Akce') – Registrace na akce</title>
    <style>
        /* CSS proměnné = barvy na jednom místě, snadno se mění vzhled celé aplikace */
        :root {
            --bg:#f3f4fb; --card:#ffffff; --text:#1e2235; --muted:#6b7280;
            --primary:#6366f1; --primary-d:#4f46e5; --danger:#ef4444; --border:#e6e8f2;
            --shadow:0 1px 3px rgba(30,34,53,.06), 0 8px 24px rgba(30,34,53,.06);
        }
        * { box-sizing: border-box; }
        body { margin:0; font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background:var(--bg); color:var(--text); line-height:1.55; }
        a { color: var(--primary-d); text-decoration:none; } a:hover { text-decoration:underline; }
        .container { max-width: 1080px; margin: 0 auto; padding: 0 16px; }

        /* Hlavička s barevným přechodem */
        header.site { background: linear-gradient(135deg, #4f46e5, #7c3aed 60%, #db2777); color:#fff; box-shadow:var(--shadow); }
        header.site .container { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; padding-top:16px; padding-bottom:16px; }
        header.site .brand { font-weight:800; font-size:1.25rem; color:#fff; letter-spacing:.2px; }
        header.site nav a { color:#fff; opacity:.9; margin-left:8px; padding:6px 14px; border-radius:999px; }
        header.site nav a:hover { background:rgba(255,255,255,.18); text-decoration:none; opacity:1; }

        main { padding: 28px 0 56px; }
        h1 { margin:0 0 18px; font-size:1.9rem; letter-spacing:-.3px; }
        h2 { font-size:1.25rem; margin:24px 0 12px; }

        /* Mřížka karet: sama se přizpůsobí šířce displeje (responzivita) */
        .grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:20px; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:20px; display:flex; flex-direction:column; gap:8px; box-shadow:var(--shadow); transition: transform .15s, box-shadow .15s; }
        .card:hover { transform: translateY(-3px); box-shadow:0 12px 30px rgba(79,70,229,.18); }
        .card h3 { margin:0; font-size:1.15rem; } .card h3 a { color:var(--text); }
        .panel { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:22px; margin-bottom:22px; box-shadow:var(--shadow); }
        .meta { color:var(--muted); font-size:.93rem; }

        /* Štítky (badge) – zelený = volno, červený = obsazeno, šedý = koncept */
        .badge { display:inline-block; padding:3px 12px; border-radius:999px; font-size:.8rem; font-weight:700; background:#e0e7ff; color:#3730a3; }
        .badge.ok { background:#dcfce7; color:#166534; } .badge.full { background:#fee2e2; color:#991b1b; } .badge.draft { background:#f1f5f9; color:#475569; }

        .btn { display:inline-block; border:0; border-radius:10px; padding:10px 18px; background:var(--primary); color:#fff; font-size:.95rem; font-weight:600; cursor:pointer; transition: background .15s; }
        .btn:hover { background:var(--primary-d); text-decoration:none; }
        .btn.secondary { background:#eceefb; color:#3730a3; } .btn.secondary:hover { background:#dfe2f7; }
        .btn.danger { background:var(--danger); } .btn.danger:hover { background:#dc2626; }

        /* Formuláře */
        label { display:block; font-weight:600; margin:14px 0 5px; }
        input[type=text], input[type=email], input[type=number], input[type=datetime-local], input[type=month] { width:100%; padding:10px 12px; border:1px solid #cdd3e6; border-radius:10px; font-size:1rem; background:#fff; }
        input:focus { outline:2px solid #c7d2fe; border-color:var(--primary); }
        .checkbox { display:flex; align-items:center; gap:8px; margin-top:16px; } .checkbox label { margin:0; }
        .error { color:var(--danger); font-size:.88rem; margin-top:4px; }
        .alert { padding:13px 18px; border-radius:12px; margin-bottom:18px; font-weight:500; }
        .alert.ok { background:#dcfce7; color:#166534; } .alert.err { background:#fee2e2; color:#991b1b; }

        /* Filtr: na mobilu pod sebou, od 640 px vedle sebe */
        .filters { display:grid; grid-template-columns: 1fr; gap:12px; align-items:end; }
        @media (min-width: 640px) { .filters { grid-template-columns: 1fr 1fr auto; } }

        table { width:100%; border-collapse:collapse; background:var(--card); border-radius:16px; overflow:hidden; box-shadow:var(--shadow); }
        th { background:#f6f7fd; color:var(--muted); font-size:.8rem; text-transform:uppercase; letter-spacing:.5px; }
        th, td { text-align:left; padding:12px 14px; border-bottom:1px solid var(--border); font-size:.93rem; }
        .table-wrap { overflow-x:auto; border-radius:16px; } /* na mobilu se tabulka posouvá do strany */
        .actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; } .actions form { margin:0; }
        .pagination { margin-top:24px; } .pagination nav > div:first-child { display:none; }
        .pagination svg { width:18px; height:18px; } .pagination a, .pagination span[aria-current] span { padding:4px 8px; }
        .empty { text-align:center; color:var(--muted); padding:44px 0; }
    </style>
</head>
<body>
<header class="site">
    <div class="container">
        <a class="brand" href="{{ route('events.index') }}">📅 Registrace na akce</a>
        <nav>
            <a href="{{ route('events.index') }}">Nadcházející akce</a>
            <a href="{{ route('events.manage') }}">Správa akcí</a>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        {{-- Flash zpráva po úspěšné akci (uložená v session v kontroleru přes ->with('status', ...)) --}}
        @if (session('status'))
            <div class="alert ok">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>
</main>
</body>
</html>
