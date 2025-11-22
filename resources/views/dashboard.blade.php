{{-- resources/views/dashboard/index.blade.php --}}
@php($u = Auth::user())
<!doctype html><html lang="fr"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard Admin</title>
<style>
  :root{--ink:#1b120c;--muted:#6b5246;--stroke:#ead7c8;--brown:#6b3e2e;--orange:#d4752b;--bg:#f7f5f3;--paper:#fff;--r:16px}
  *{box-sizing:border-box} body{margin:0;font-family:system-ui,Segoe UI,Roboto;background:var(--bg);color:var(--ink)}
  .wrap{display:grid;grid-template-columns:240px 1fr;min-height:100vh}
  aside{background:#fff;border-right:1px solid var(--stroke);padding:18px}
  .logo{display:flex;gap:10px;align-items:center;font-weight:800;color:var(--brown);margin-bottom:14px}
  .logo img{width:28px;height:28px;object-fit:contain}
  nav a{display:block;padding:10px 12px;border-radius:10px;color:var(--ink);text-decoration:none}
  nav a:hover{background:#fff3ea}
  header{display:flex;justify-content:space-between;align-items:center;background:#fff;border-bottom:1px solid var(--stroke);padding:12px 18px}
  main{padding:18px}
  .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
  .card{background:var(--paper);border:1px solid var(--stroke);border-radius:var(--r);padding:14px}
  .k{color:var(--muted);font-size:12px;margin:0}.v{margin:2px 0 0;font-weight:800;font-size:22px;color:var(--brown)}
  @media (max-width:900px){.grid{grid-template-columns:repeat(2,1fr)} .wrap{grid-template-columns:1fr}}
</style>
</head><body>
<div class="wrap">
  <aside>
    <div class="logo">
      <img src="{{ asset('images/logo.png') }}" alt="Logo">
      Admin • ISI-FOOD
    </div>
    <nav>
      <a href="{{ url('/dashboard') }}">📊 Tableau de bord</a>
      <a href="#">🧾 Commandes</a>
      <a href="#">🍔 Produits</a>
      <a href="#">👥 Clients</a>
      <a href="#">🛵 Livraisons</a>
      <a href="#">⚙️ Paramètres</a>
    </nav>
  </aside>

  <div>
    <header>
      <strong>Tableau de bord (Admin)</strong>
      <span style="color:var(--muted)">Connecté : {{ $u?->name ?? 'Admin' }}</span>
    </header>
    <main>
      <div class="grid">
        <div class="card"><p class="k">CA du jour</p><p class="v">185 000 FCFA</p></div>
        <div class="card"><p class="k">Cmd en attente</p><p class="v">9</p></div>
        <div class="card"><p class="k">En livraison</p><p class="v">4</p></div>
        <div class="card"><p class="k">Satisfaction</p><p class="v">4.7/5</p></div>
      </div>
    </main>
  </div>
</div>
</body></html>
