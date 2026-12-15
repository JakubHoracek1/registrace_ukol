{{-- Hlavní šablona (layout): společná hlavička, styly a místo pro obsah stránek (@yield('content')). --}}
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    {{-- viewport je nutný pro responzivní zobrazení na mobilu --}}
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Akce') – Registrace na akce</title>
    {{-- Písma z Google Fonts; při nedostupnosti se použijí systémová (fallback v font-family) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        /* Barvy a rozměry na jednom místě (CSS proměnné) */
        :root {
            --paper:#faf8f4; --surface:#ffffff; --ink:#16181d; --muted:#6a6f7a;
            --line:#e4e0d8; --accent:#b4440f; --accent-d:#8f3409; --ok:#2f6f4f; --bad:#a32020;
            --serif:"Fraunces", Georgia, "Times New Roman", serif;
            --sans:"Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--paper); color:var(--ink); font:400 16px/1.6 var(--sans); -webkit-font-smoothing:antialiased; }
        a { color:inherit; }
        .container { max-width:1040px; margin:0 auto; padding:0 20px; }

        /* Hlavička: jednoduchý nápis a odkazy, jen tenká linka */
        .site-header { border-bottom:1px solid var(--line); background:var(--paper); }
        .site-header .container { display:flex; flex-wrap:wrap; align-items:baseline; justify-content:space-between; gap:8px 24px; padding-top:20px; padding-bottom:18px; }
        .brand { font:600 1.35rem/1 var(--serif); text-decoration:none; letter-spacing:-.01em; }
        .site-header nav { display:flex; gap:24px; font-size:.92rem; }
        .site-header nav a { text-decoration:none; color:var(--muted); padding-bottom:3px; border-bottom:2px solid transparent; }
        .site-header nav a:hover, .site-header nav a[aria-current] { color:var(--ink); border-bottom-color:var(--accent); }

        main { padding:44px 0 80px; }
        .page-head { margin-bottom:32px; max-width:640px; }
        .eyebrow { font-size:.78rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--accent); margin:0 0 10px; }
        h1 { font:500 clamp(2rem,5vw,2.9rem)/1.1 var(--serif); letter-spacing:-.02em; margin:0 0 12px; }
        h2 { font:500 1.4rem/1.2 var(--serif); margin:0 0 14px; }
        .lead { color:var(--muted); margin:0; }
        .muted { color:var(--muted); }

        /* Seznam akcí: řádky s datumovým blokem místo „kartiček“ */
        .event-list { display:grid; gap:0; border-top:1px solid var(--ink); }
        .event { display:grid; grid-template-columns:76px 1fr; gap:6px 24px; padding:22px 0; border-bottom:1px solid var(--line); }
        .event-date { text-align:center; line-height:1; padding-top:2px; }
        .event-date .day { font:500 2.3rem/1 var(--serif); display:block; }
        .event-date .mon { font-size:.72rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--accent); display:block; margin-top:6px; }
        .event h3 { font:500 1.35rem/1.25 var(--serif); margin:0 0 6px; }
        .event h3 a { text-decoration:none; } .event h3 a:hover { color:var(--accent); }
        .event-meta { display:flex; flex-wrap:wrap; gap:4px 18px; font-size:.9rem; color:var(--muted); }
        .event-side { grid-column:2; display:flex; flex-wrap:wrap; align-items:center; gap:10px 18px; margin-top:10px; }
        @media (min-width:720px) {
            .event { grid-template-columns:76px 1fr auto; align-items:center; }
            .event-side { grid-column:3; margin:0; flex-direction:column; align-items:flex-end; gap:8px; }
        }

        /* Stav kapacity */
        .status { font-size:.84rem; font-weight:600; }
        .status.ok { color:var(--ok); } .status.full { color:var(--bad); } .status.draft { color:var(--muted); }
        .bar { width:120px; height:4px; background:var(--line); } .bar i { display:block; height:100%; background:var(--ink); }

        /* Tlačítka */
        .btn { display:inline-block; font:600 .9rem/1 var(--sans); padding:12px 20px; border:1px solid var(--ink); background:var(--ink); color:#fff; text-decoration:none; cursor:pointer; border-radius:3px; }
        .btn:hover { background:var(--accent); border-color:var(--accent); }
        .btn.ghost { background:transparent; color:var(--ink); } .btn.ghost:hover { background:var(--ink); color:#fff; border-color:var(--ink); }
        .btn.danger { background:transparent; color:var(--bad); border-color:var(--bad); } .btn.danger:hover { background:var(--bad); color:#fff; }
        .btn.small { padding:8px 12px; font-size:.82rem; }

        /* Filtr */
        .filters { display:grid; grid-template-columns:1fr; gap:14px; align-items:end; margin-bottom:32px; padding:18px 0; border-top:1px solid var(--line); border-bottom:1px solid var(--line); }
        @media (min-width:680px) { .filters { grid-template-columns:200px 1fr auto; } }

        /* Formuláře */
        label { display:block; font-size:.82rem; font-weight:600; margin:0 0 6px; }
        .field { margin-bottom:18px; }
        input[type=text], input[type=email], input[type=number], input[type=datetime-local], input[type=month] {
            width:100%; padding:11px 12px; font:inherit; color:inherit; background:var(--surface); border:1px solid #cfc9bd; border-radius:3px;
        }
        input:focus { outline:none; border-color:var(--ink); box-shadow:0 0 0 3px rgba(22,24,29,.12); }
        .check { display:flex; align-items:center; gap:10px; margin-bottom:22px; } .check label { margin:0; font-weight:500; font-size:.95rem; }
        .error { color:var(--bad); font-size:.84rem; margin-top:5px; }
        .alert { padding:14px 18px; margin-bottom:28px; border-left:3px solid var(--ok); background:#eef4f0; font-size:.95rem; }
        .alert.err { border-left-color:var(--bad); background:#f8eded; color:var(--bad); }

        /* Detail akce: obsah vlevo, registrace vpravo (na mobilu pod sebou) */
        .detail { display:grid; gap:36px; }
        @media (min-width:860px) { .detail { grid-template-columns:1fr 340px; align-items:start; } }
        .facts { margin:24px 0 0; border-top:1px solid var(--line); }
        .facts div { display:flex; justify-content:space-between; gap:16px; padding:12px 0; border-bottom:1px solid var(--line); }
        .facts dt { color:var(--muted); font-size:.9rem; } .facts dd { margin:0; font-weight:500; text-align:right; }
        .panel { background:var(--surface); border:1px solid var(--line); border-top:3px solid var(--ink); padding:24px; }
        .back { display:inline-block; font-size:.9rem; color:var(--muted); text-decoration:none; margin-bottom:22px; } .back:hover { color:var(--ink); }

        /* Tabulky (správa) */
        .table-wrap { overflow-x:auto; border-top:1px solid var(--ink); }
        table { width:100%; border-collapse:collapse; min-width:640px; }
        th { text-align:left; font-size:.74rem; letter-spacing:.1em; text-transform:uppercase; color:var(--muted); font-weight:600; }
        th, td { padding:14px 12px 14px 0; border-bottom:1px solid var(--line); font-size:.93rem; vertical-align:middle; }
        td a { text-decoration:none; font-weight:500; } td a:hover { color:var(--accent); }
        .actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; } .actions form { margin:0; }
        .head-row { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:end; gap:16px; margin-bottom:28px; }
        .form-wrap { max-width:560px; }
        .pagination { margin-top:28px; font-size:.9rem; } .pagination nav > div:first-child { display:none; }
        .pagination svg { width:16px; height:16px; } .pagination a, .pagination span[aria-current] span { padding:4px 8px; }
        .empty { padding:56px 0; color:var(--muted); text-align:center; border-top:1px solid var(--line); }
    </style>
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="brand" href="{{ route('events.index') }}">Akce &amp; registrace</a>
        <nav>
            {{-- aria-current zvýrazní aktivní položku menu --}}
            <a href="{{ route('events.index') }}" @if(request()->routeIs('events.index', 'events.show', 'home')) aria-current="page" @endif>Program</a>
            <a href="{{ route('events.manage') }}" @if(request()->routeIs('events.manage', 'events.create', 'events.edit')) aria-current="page" @endif>Správa</a>
        </nav>
    </div>
</header>
<main>
    <div class="container">
        {{-- Flash zpráva po úspěšné akci (uložená v kontroleru přes ->with('status', ...)) --}}
        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>
</main>
</body>
</html>
