{{-- resources/views/admin/dashboard/index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard · ISI-FOOD </title>

  <style>
    :root{
      --bg:#ffffff; --paper:#fff8f3; --ink:#1b120c; --muted:#6b5246;
      --brown:#6b3e2e; --brown-2:#8a513b; --orange:#d4752b; --gold:#f2b571;
      --stroke:#ead7c8; --green:#16a34a; --red:#dc2626; --radius:16px;
      --shadow:0 12px 28px rgb(0 0 0 / .10);
      --shadow-soft:0 8px 20px rgb(0 0 0 / .08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial;background:#fff;color:var(--ink)}
    a{color:inherit;text-decoration:none}

    .layout{display:grid;grid-template-columns:260px 1fr;min-height:100vh;background:
      radial-gradient(1000px 500px at -10% -10%, #fff6ee 18%, transparent 60%), #fff}
    /* SIDEBAR */
    .aside{background:linear-gradient(180deg, #6b3e2e, #8a513b);color:#fff; position:sticky; top:0; align-self:start; height:100vh}
    .brand{display:flex;align-items:center;gap:10px;padding:18px 16px;border-bottom:1px solid #ffffff22}
    .brand img{width:34px;height:34px;object-fit:contain;border-radius:8px;background:#fff}
    .brand .t{font-weight:800;letter-spacing:.3px}
    .nav a{display:flex;align-items:center;gap:10px;padding:12px 16px;margin:8px 10px;border-radius:10px;opacity:.95}
    .nav a:hover,.nav a.active{background:#ffffff18}
    .nav small{opacity:.85}

    /* TOPBAR */
    .topbar{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;
      position:sticky;top:0;background:#fff;border-bottom:1px solid var(--stroke);z-index:5}
    .search{display:flex;align-items:center;gap:8px;padding:10px 12px;border:1px solid var(--stroke);
      border-radius:12px;background:#fff8f3;min-width:280px}
    .user{display:flex;align-items:center;gap:12px}
    .avatar{width:36px;height:36px;border-radius:999px;background:#eee}

    /* CONTENT */
    .content{padding:18px}
    .grid{display:grid;gap:14px}
    .kpis{grid-template-columns:repeat(4,1fr)}
    .cards-2{grid-template-columns:2fr 1fr}

    .card{background:linear-gradient(180deg,#fff,var(--paper));border:1px solid var(--stroke);
      border-radius:var(--radius);box-shadow:var(--shadow-soft);padding:16px}
    .kpi{display:flex;align-items:flex-start;gap:12px;transition:transform .15s ease}
    .kpi:hover{transform:translateY(-2px)}
    .kpi .badge{width:42px;height:42px;border-radius:12px;background:#fff;border:1px solid var(--stroke);
      display:grid;place-items:center}
    .kpi h3{margin:0 0 2px;font-size:13px;color:var(--muted)}
    .kpi .v{font-size:22px;font-weight:800}
    .trend{font-size:12px}
    .trend.up{color:var(--green)} .trend.down{color:var(--red)}

    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid var(--stroke);text-align:left;font-size:14px}
    th{color:var(--muted);font-weight:600}
    .status{padding:4px 8px;border-radius:999px;font-size:12px;border:1px solid var(--stroke)}
    .status.paid{background:#e6f7eb;color:#166534;border-color:#bbf7d0}
    .status.pending{background:#fff7e6;color:#9a3412;border-color:#fde68a}
    .status.cancel{background:#fee2e2;color:#991b1b;border-color:#fecaca}

    /* animations douces */
    .reveal{opacity:0;transform:translateY(12px);transition:opacity .5s ease,transform .5s ease}
    .reveal.in{opacity:1;transform:none}

    @media(max-width:1100px){
      .layout{grid-template-columns:90px 1fr}
      .brand .t{display:none}
      .nav a small{display:none}
    }
    @media(max-width:900px){
      .kpis{grid-template-columns:repeat(2,1fr)}
      .cards-2{grid-template-columns:1fr}
    }
    @media(max-width:560px){
      .layout{grid-template-columns:1fr}
      .aside{position:static;height:auto}
    }
  </style>
</head>
<body>
  <div class="layout">
    <!-- SIDEBAR -->
    <aside class="aside">
      <div class="brand">
       {{-- version Laravel correcte aussi --}}
       <img src="{{ asset('storage/products/logo.png') }}" alt="Logo">



        <div class="t">ISI<b>FOOD</b></div>
      </div>
    <nav class="nav">
  <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span>🏠</span> <small>Dashboard</small></a>
  <a href="{{ route('admin.kitchen.index') }}" class="{{ request()->routeIs('admin.kitchen.*') ? 'active' : '' }}"><span>🍳</span> <small>Cuisine</small></a>
   <a href="{{ route('admin.products.index') }}"><span>🍔</span> <small>Produits</small></a>
  <a href="{{ route('admin.orders.index') }}">🧾 Commandes</a>
  <a href="{{ route('admin.clients.index') }}">👥 Clients</a>
  <a href="{{ route('admin.livreurs.index') }}">🛵 Livreurs</a>
  <a href="{{ route('admin.settings.edit') }}">⚙️ Paramètres</a>


</nav>

    </aside>

    <!-- MAIN -->
    <div>
      <div class="topbar">
        <div class="search">
          🔎 <input type="search" placeholder="Rechercher une commande, un client…" style="border:0;background:transparent;outline:0;flex:1">
        </div>
        <div class="user">
          <div class="avatar"></div>
          <div>
            <div style="font-weight:700">{{ auth()->user()->name ?? 'Admin' }}</div>
            <div style="font-size:12px;color:var(--muted)">Ndeye Astou kounta</div>
          </div>
        </div>
      </div>

      <main class="content">
        <!-- KPIs -->
        <section class="grid kpis">
          <div class="card kpi reveal">
            <div class="badge">🧾</div>
            <div>
              <h3>Commandes du jour</h3>
              <div class="v">42</div>
              <div class="trend up">+12% vs hier</div>
            </div>
          </div>
          <div class="card kpi reveal">
            <div class="badge">💵</div>
            <div>
              <h3>CA du jour</h3>
              <div class="v">185 000 FCFA</div>
              <div class="trend up">+7% vs moy. 7j</div>
            </div>
          </div>
          <div class="card kpi reveal">
            <div class="badge">⏳</div>
            <div>
              <h3>En attente</h3>
              <div class="v">9</div>
              <div class="trend down">-2 vs hier</div>
            </div>
          </div>
          <div class="card kpi reveal">
            <div class="badge">⭐</div>
            <div>
              <h3>Satisfaction</h3>
              <div class="v">4.7 / 5</div>
              <div class="trend up">+0.2</div>
            </div>
          </div>
        </section>

        <!-- Graphiques + Top catégories -->
        <section class="grid cards-2" style="margin-top:14px">
          <div class="card reveal">
            <h3 style="margin:0 0 8px;color:var(--brown)">Chiffre d’affaires (7 derniers jours)</h3>
            <canvas id="chartCA" height="120"></canvas>
          </div>

          <div class="card reveal">
            <h3 style="margin:0 0 8px;color:var(--brown)">Top catégories</h3>
            <canvas id="chartPie" height="180"></canvas>
          </div>
        </section>

        <!-- Dernières commandes -->
        <section class="card reveal" style="margin-top:14px">
          <h3 style="margin:0 0 8px;color:var(--brown)">Dernières commandes</h3>
          <table>
            <thead>
              <tr>
                <th>#</th><th>Client</th><th>Heure</th><th>Montant</th><th>Statut</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>ORD-1024</td><td>Omar kounta</td><td>18:02</td><td>12 500 FCFA</td><td><span class="status paid">Payée</span></td></tr>
              <tr><td>ORD-1023</td><td>Mbarka kounta</td><td>17:51</td><td>8 000 FCFA</td><td><span class="status pending">En attente</span></td></tr>
              <tr><td>ORD-1022</td><td>Penda kounta</td><td>17:36</td><td>15 000 FCFA</td><td><span class="status paid">Payée</span></td></tr>
              <tr><td>ORD-1021</td><td>Cheikh becaye</td><td>17:20</td><td>6 500 FCFA</td><td><span class="status cancel">Annulée</span></td></tr>
            </tbody>
          </table>
        </section>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    // Apparitions
    const io = new IntersectionObserver(es=>es.forEach(e=>{
      if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); }
    }),{threshold:.12});
    document.querySelectorAll('.reveal').forEach(el=>io.observe(el));

    // Graph CA 7 jours (mock)
    new Chart(document.getElementById('chartCA'), {
      type: 'line',
      data: {
        labels: ['L','M','M','J','V','S','D'],
        datasets: [{
          label: 'CA (FCFA)',
          data: [120000, 150000, 90000, 180000, 200000, 165000, 185000],
          tension: .35,
          fill: true,
          borderColor: '#d4752b',
          backgroundColor: 'rgba(212,117,43,.12)',
          pointRadius: 3
        }]
      },
      options: {
        plugins:{legend:{display:false}},
        scales:{
          x:{grid:{display:false}},
          y:{grid:{color:'rgba(0,0,0,.05)'}, ticks:{callback:v=>v.toLocaleString('fr-FR')+' FCFA'}}
        }
      }
    });

    // Camembert top catégories (mock)
    new Chart(document.getElementById('chartPie'), {
      type:'doughnut',
      data:{
        labels:['Burgers','Pizzas','Tacos','Boissons'],
        datasets:[{data:[38,28,22,12],
          backgroundColor:['#8a513b','#d4752b','#f2b571','#6b3e2e'],
          borderColor:'#fff', borderWidth:2}]
      },
      options:{plugins:{legend:{position:'bottom'}}}
    });
  </script>
</body>
</html>
