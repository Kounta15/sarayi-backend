@include('admin.partials.head')
<body>
<div class="layout">
  @include('admin.partials.sidebar')
  <div>
    @include('admin.partials.topbar')
    <main class="content">
      <h2 style="margin:0 0 12px;color:var(--brown)">Paramètres</h2>

      <section class="grid kpis">
        <a class="card kpi" href="#"><div class="badge">🏷️</div><div><h3>Catégories</h3><div class="v">Gérer</div></div></a>
        <a class="card kpi" href="#"><div class="badge">👤</div><div><h3>Utilisateurs & Rôles</h3><div class="v">Gérer</div></div></a>
        <a class="card kpi" href="#"><div class="badge">💳</div><div><h3>Paiements</h3><div class="v">Configurer</div></div></a>
        <a class="card kpi" href="#"><div class="badge">🛵</div><div><h3>Zones de livraison</h3><div class="v">Configurer</div></div></a>
      </section>
    </main>
  </div>
</div>
</body>
</html>
