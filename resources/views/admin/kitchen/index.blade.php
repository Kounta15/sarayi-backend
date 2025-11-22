{{-- resources/views/admin/kitchen/index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Cuisine  · ISI-FOOD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root{
      --bg:#f7f5f3; --paper:#ffffff; --ink:#1b120c; --muted:#6b5246;
      --brown:#6b3e2e; --brown-2:#8a513b; --orange:#d4752b; --gold:#f2b571;
      --line:#ead7c8; --green:#16a34a; --red:#dc2626; --amber:#b45309;
      --radius:16px; --shadow:0 10px 30px rgb(0 0 0 / .10);
      --shadow-soft:0 6px 18px rgb(0 0 0 / .08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0;background:var(--bg);color:var(--ink);font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial}

    .wrap{max-width:1200px;margin-inline:auto;padding:18px}
    .topbar{display:flex;align-items:center;gap:14px;justify-content:space-between;margin-bottom:16px}
    .brand{display:flex;align-items:center;gap:12px}
    .brand .dot{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;
      background:linear-gradient(180deg,#6b3e2e,#8a513b);color:#fff;box-shadow:var(--shadow-soft)}
    .brand h1{margin:0;font-size:22px;letter-spacing:.3px}
    .crumbs a{color:var(--brown-2);text-decoration:none}
    .crumbs a:hover{opacity:.85}

    .cards{display:grid;gap:14px;grid-template-columns:repeat(4,1fr);margin-bottom:16px}
    .card{background:var(--paper);border:1px solid var(--line);border-radius:14px;padding:14px;box-shadow:var(--shadow-soft)}
    .k{font-size:13px;color:var(--muted);margin-bottom:6px}
    .v{font-weight:800;font-size:22px}
    .pill{display:inline-flex;align-items:center;gap:6px;padding:4px 8px;border-radius:999px;font-size:12px;border:1px solid var(--line)}
    .pill.recue{background:#fff8f3;color:#8a513b}
    .pill.preparee{background:#fff7e6;color:#9a3412}
    .pill.prete{background:#e6f7eb;color:#166534;border-color:#bbf7d0}

    .panel{background:var(--paper);border:1px solid var(--line);border-radius:16px;box-shadow:var(--shadow)}
    .panel-h{display:flex;align-items:center;justify-content:space-between;padding:12px 14px;border-bottom:1px solid var(--line)}
    .filters{display:flex;flex-wrap:wrap;gap:10px}
    .inp,.sel{height:38px;padding:0 12px;border:1px solid var(--line);border-radius:10px;background:#fff}
    .btn{height:38px;padding:0 14px;border:0;border-radius:10px;background:var(--brown-2);color:#fff;font-weight:600;cursor:pointer}
    .btn.alt{background:#fff;color:var(--brown-2);border:1px solid var(--line)}
    .btn.ghost{background:transparent;color:var(--brown-2);border:1px dashed var(--line)}
    .btn:disabled{opacity:.5;cursor:not-allowed}

    .table{width:100%;border-collapse:collapse}
    .table th,.table td{padding:12px;border-bottom:1px solid var(--line);text-align:left;font-size:14px}
    .table th{color:var(--muted);font-weight:700}
    .row:hover{background:#fff8f3}

    .badge{font-size:12px;padding:4px 8px;border-radius:999px;border:1px solid var(--line)}
    .badge.recue{background:#fff8f3;color:#8a513b}
    .badge.preparee{background:#fff7e6;color:#9a3412}
    .badge.prete{background:#e6f7eb;color:#166534;border-color:#bbf7d0}

    .actions{display:flex;gap:6px;flex-wrap:wrap}
    .mini{height:32px;padding:0 10px;border-radius:8px;border:0}
    .mini.start{background:#fff7e6;color:#9a3412;border:1px solid #fde68a}
    .mini.ready{background:#e6f7eb;color:#166534;border:1px solid #bbf7d0}
    .empty{padding:18px;text-align:center;color:var(--muted);background:#fff8f3;border-radius:12px;margin:12px}

    .side{min-width:280px}
    .layout{display:grid;grid-template-columns:1fr 320px;gap:16px}
    .help{padding:14px}
    .help h3{margin:0 0 8px;color:var(--brown)}
    .hint{font-size:13px;color:var(--muted);line-height:1.6}

    @media(max-width:1000px){
      .cards{grid-template-columns:repeat(2,1fr)}
      .layout{grid-template-columns:1fr}
      .side{order:-1}
    }
    @media(max-width:560px){
      .cards{grid-template-columns:1fr}
      .panel-h{align-items:stretch;gap:12px;flex-direction:column}
      .filters{width:100%}
      .filters > *{flex:1}
    }
  </style>
</head>
<body>
<div class="wrap">

  <div class="topbar">
    <div class="brand">
      <div class="dot">👨‍🍳</div>
      <h1>Cuisine </h1>
    </div>
    <div class="crumbs">
      <a href="{{ route('admin.dashboard') }}">← Dashboard</a>
    </div>
  </div>

  {{-- KPIs --}}
  <div class="cards">
    <div class="card">
      <div class="k">Total du jour</div>
      <div class="v">{{ number_format(($counts['total'] ?? 0), 0, ',', ' ') }}</div>
    </div>
    <div class="card">
      <div class="k">Reçues</div>
      <div class="v">{{ $counts['recue'] ?? 0 }}</div>
      <div class="pill recue" style="margin-top:8px">En file</div>
    </div>
    <div class="card">
      <div class="k">En préparation</div>
      <div class="v">{{ $counts['preparee'] ?? 0 }}</div>
      <div class="pill preparee" style="margin-top:8px">On cuisine</div>
    </div>
    <div class="card">
      <div class="k">Prêtes</div>
      <div class="v">{{ $counts['prete'] ?? 0 }}</div>
      <div class="pill prete" style="margin-top:8px">À remettre</div>
    </div>
  </div>

  <div class="layout">
    <div class="panel">
      <div class="panel-h">
        <div class="filters">
          <form method="GET" action="{{ route('admin.kitchen.index') }}" style="display:flex;gap:10px;flex-wrap:wrap">
            <input name="q" value="{{ request('q') }}" class="inp" placeholder="Code/Client…">
            <select name="status" class="sel">
              <option value="">— Statut —</option>
              @foreach (['recue'=>'Reçue','preparee'=>'Préparée','prete'=>'Prête'] as $k=>$label)
                <option value="{{ $k }}" @selected(request('status')===$k)>{{ $label }}</option>
              @endforeach
            </select>
            <button class="btn" type="submit">Filtrer</button>
            @if(request()->hasAny(['q','status']))
              <a class="btn alt" href="{{ route('admin.kitchen.index') }}">Réinitialiser</a>
            @endif
          </form>
        </div>
        <div>
          <span class="pill" title="Date du jour">{{ now()->translatedFormat('d M Y') }}</span>
        </div>
      </div>

      <div style="overflow:auto">
        <table class="table">
  <thead>
    <tr>
      <th>Code</th>
      <th>Client</th>
      <th>Total</th>
      <th>Statut</th>
      <th>Créée le</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($orders as $order)
      <tr>
        <td>{{ $order->code }}</td>
        <td>{{ $order->customer_name ?? '—' }}</td>
        <td>{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
        <td>{{ $order->status }}</td>
        <td>{{ $order->created_at }}</td>
      </tr>
    @endforeach
  </tbody>
</table>

      </div>

      @isset($ordersToday)
        @if(method_exists($ordersToday,'links'))
          <div style="padding:12px 14px">{{ $ordersToday->withQueryString()->links() }}</div>
        @endif
      @endisset
    </div>

    <aside class="panel side">
      <div class="help">
        <h3>Raccourcis</h3>
        <p><a class="btn ghost" href="{{ route('admin.dashboard') }}">← Dashboard</a></p>
        <h3>Mode d’emploi</h3>
        <p class="hint">
          • Cliquez sur <b>Passer à…</b> pour faire évoluer le statut : <b>recue → preparee → prete</b>.<br>
          • Les commandes « <b>prêtes</b> » peuvent être remises au livreur.<br>
          • Utilisez la barre de filtre pour chercher par <b>code</b> ou <b>client</b>.
        </p>
      </div>
    </aside>
  </div>
</div>

<script>
  // Auto-submit de mini formulaires si un jour tu rajoutes des toggles (pas requis ici).
  document.querySelectorAll('input[data-autosubmit]').forEach(el=>{
    el.addEventListener('change', e => el.closest('form')?.submit());
  });
</script>
</body>
</html>
