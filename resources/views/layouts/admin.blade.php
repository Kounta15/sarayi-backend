{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Admin · ISI-FOOD')</title>
  <style>
    :root{ --line:#ead7c8; --paper:#fff; --muted:#6b5246; --brown:#6b3e2e; --radius:14px; }
    *{box-sizing:border-box}
    body{ margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto; background:#faf7f4; color:#1b120c; }
    a{ color:inherit; text-decoration:none }
    .layout{ display:grid; grid-template-columns: 220px 1fr; min-height:100vh; }
    header{ grid-column:1 / -1; background:linear-gradient(90deg,#6b3e2e,#8a513b); color:#fff; padding:12px 16px; font-weight:700; }
    .sidebar{ background:#fff; border-right:1px solid var(--line); padding:16px 10px; }
    .sidebar ul{ list-style:none; padding:0; margin:0; display:grid; gap:6px }
    .sidebar a{ display:block; padding:10px 12px; border-radius:10px; border:1px solid transparent }
    .sidebar a:hover{ background:#fff7f1; border-color:var(--line) }
    main{ padding:18px; }
    .wrap{ max-width:1100px; margin:0 auto; }
    .top{ display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
    .btn{ height:38px; padding:0 14px; border:0; border-radius:10px; background:linear-gradient(90deg,#6b3e2e,#8a513b); color:#fff; font-weight:700; display:inline-flex; align-items:center; }
    .a{ padding:8px 10px; border-radius:10px; border:1px solid var(--line); background:#fff; }
    .inp{ height:38px; padding:0 12px; border:1px solid var(--line); border-radius:10px; background:#fff; }
    .bar{ display:flex; gap:8px; align-items:center; }
    .card{ background:var(--paper); border:1px solid var(--line); border-radius:var(--radius); padding:14px; }
    .grid{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    table{ width:100%; border-collapse:collapse }
    th,td{ padding:10px; border-bottom:1px solid var(--line); text-align:left; font-size:14px }
    th{ color:var(--muted) }
    .badge{ padding:2px 8px; border-radius:999px; border:1px solid var(--line); font-size:12px }
    .muted{ color:var(--muted); font-size:12px }
    .row{ display:flex; gap:10px; align-items:center }
    @media (max-width: 900px){ .layout{ grid-template-columns: 1fr } .sidebar{ display:none } }
  </style>
  @stack('head')
</head>
<body>
  <div class="layout">
    <header>ISI-FOOD · Administration</header>

    <aside class="sidebar">
      <ul>
        <li><a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a></li>
        <li><a href="{{ route('admin.products.index') }}">🍔 Stocks</a></li>
        <li><a href="{{ route('admin.orders.index') }}">🧾 Commandes</a></li>
        <li><a href="{{ route('admin.clients.index') }}">👥 Clients</a></li>
        <li><a href="{{ route('admin.livreurs.index') }}">🛵 Livreurs</a></li>
        <li><a href="{{ route('admin.settings.edit') }}">⚙️ Paramètres</a></li>
      </ul>
    </aside>

    <main>
      @yield('content')
    </main>
  </div>

  @stack('scripts')
</body>
</html>
