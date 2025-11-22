{{-- resources/views/home.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Accueil · ISI-FOOD</title>

  {{-- Leaflet (carte) --}}
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <script defer src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

  <style>
    :root{
      /* PALETTE CLAIRE + ACCENTS MARRON/ORANGE */
      --bg:#ffffff;
      --paper:#fff8f3;
      --ink:#1b120c;
      --muted:#6b5246;
      --brown:#6b3e2e;
      --brown-2:#8a513b;
      --orange:#d4752b;
      --gold:#f2b571;
      --stroke:#ead7c8;
      --radius:18px;
      --shadow:0 12px 28px rgb(0 0 0 / .10);
      --shadow-soft:0 8px 20px rgb(0 0 0 / .08);
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      font-family: system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial;
      background:
        radial-gradient(1200px 560px at 90% -10%, #fff3ea 20%, transparent 60%),
        radial-gradient(900px 520px at -10% 0%, #fff6ee 18%, transparent 60%),
        var(--bg);
      color:var(--ink);
    }
    a{color:inherit; text-decoration:none}
    .container{max-width:1120px; margin:auto; padding:20px}

    /* HEADER */
    header{
      position:sticky; top:0; z-index:10;
      backdrop-filter:saturate(130%) blur(6px);
      background:linear-gradient(180deg, #6b3e2ee6, #6b3e2eb3 70%, transparent);
      border-bottom:1px solid var(--stroke);
      color:#fff;
    }
    .nav{display:flex; align-items:center; justify-content:space-between; padding:18px 0;}
    .brand{font-weight:800; letter-spacing:.5px}
    .brand b{color:var(--gold)}
    .btn{
      display:inline-flex; align-items:center; gap:10px;
      padding:12px 18px; border-radius:12px; border:1px solid var(--brown);
      background:#fff; color:var(--brown); box-shadow:var(--shadow-soft);
      transition:.18s transform,.18s box-shadow,.18s filter;
    }
    .btn:hover{transform:translateY(-2px); box-shadow:0 14px 30px rgb(0 0 0 / .12)}
    .btn.primary{background:linear-gradient(90deg, var(--brown), var(--orange)); color:#fff; border-color:transparent; font-weight:700}

    /* HERO */
    .hero{display:grid; grid-template-columns:1.15fr 1fr; gap:28px; align-items:center; padding:28px 0 8px;}
    .hero h1{font-size: clamp(28px, 3.6vw, 48px); line-height:1.05; margin:0 0 14px; color:var(--brown)}
    .hero p{color:var(--muted); margin:0 0 22px; font-size: clamp(14px,1.2vw,18px)}
    .hero-actions{display:flex; gap:12px; flex-wrap:wrap}

    /* Vitrine à droite */
    .vitrine{
      position:relative; border-radius: var(--radius); overflow:hidden;
      min-height: 380px; border:1px solid var(--stroke); background:#efe6df;
      box-shadow: var(--shadow);
      transform: translateZ(0); /* pour le parallax */
    }
    .vitrine .bg{
      position:absolute; inset:-10% -10% 0 -10%;
      background: url('{{ asset('images/menu/IMG-20251023-WA0041.jpg') }}') center/cover no-repeat;
      filter: saturate(1.05) contrast(1.02);
      transform: translateY(0); transition: transform .6s ease-out;
      will-change: transform;
    }
    .vitrine::after{
      content:""; position:absolute; inset:0;
      background: linear-gradient(180deg, #00000030, #00000055 60%, #00000080);
      pointer-events:none;
    }
    .vitrine-badge{
      position:absolute; top:16px; left:16px; z-index:1;
      background:#ffffffcf; color:var(--brown);
      border:1px solid var(--stroke); padding:8px 12px; font-size:12px; border-radius:999px;
      backdrop-filter: blur(4px);
    }
    .vitrine-cards{
      position:absolute; left:16px; right:16px; bottom:16px; z-index:1;
      display:grid; grid-template-columns:repeat(3,1fr); gap:12px;
    }
    .mini-card{
      background:#fff; border:1px solid var(--stroke); color:var(--ink);
      border-radius:14px; overflow:hidden; display:grid; grid-template-rows:120px auto;
      box-shadow: var(--shadow-soft);
      transform: translateY(8px) scale(.98);
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .mini-card:hover{transform: translateY(0) scale(1.01); box-shadow:0 18px 34px rgb(0 0 0 / .14)}
    .mini-card img{width:100%; height:120px; object-fit:cover; display:block; transition: transform .5s ease}
    .mini-card:hover img{transform: scale(1.06)}
    .mini-card div{padding:10px}
    .mini-card h4{margin:0 0 4px; font-size:14px; color:var(--brown)}
    .mini-card small{color:var(--muted); font-weight:600}

    /* Sections & cartes info */
    .section{padding:38px 0}
    .cards{display:grid; grid-template-columns:repeat(3,1fr); gap:14px}
    .card{
      background:linear-gradient(180deg, #ffffff, var(--paper));
      border:1px solid var(--stroke); border-left:6px solid var(--brown);
      border-radius:16px; padding:16px; box-shadow: var(--shadow-soft);
      color:var(--ink);
      opacity:0; transform: translateY(16px);
      transition: opacity .6s ease, transform .6s ease;
    }
    .card.reveal--in{opacity:1; transform:none}
    .card h3{margin:0 0 6px; color:var(--brown)}
    .card .muted{color:var(--muted)}

    /* Galerie */
    .gallery{display:grid; grid-template-columns:repeat(4,1fr); gap:10px}
    .gallery figure{
      margin:0; position:relative; overflow:hidden; border-radius:12px;
      border:1px solid var(--stroke); box-shadow:var(--shadow-soft);
      transform: translateY(14px); opacity:0; transition:opacity .7s ease, transform .7s ease;
    }
    .gallery figure.reveal--in{opacity:1; transform:none}
    .gallery img{width:100%; height:180px; object-fit:cover; display:block; transition: transform .6s ease, filter .3s}
    .gallery figure:hover img{transform: scale(1.08); filter: saturate(1.05)}
    .gallery figcaption{
      position:absolute; inset:auto 0 0 0; padding:8px 10px; font-size:12px;
      background:linear-gradient(180deg, transparent, #0008); color:#fff
    }

    /* Carte de localisation */
    #map{
      width:100%; height:380px; border-radius:16px; border:1px solid var(--stroke);
      box-shadow: var(--shadow-soft); overflow:hidden
    }
    .map-wrap{display:grid; grid-template-columns: 1.2fr .8fr; gap:16px; align-items:stretch}
    .map-card{background:#fff; border:1px solid var(--stroke); border-radius:16px; padding:16px; box-shadow:var(--shadow-soft)}

    footer{color:var(--muted); font-size:13px; padding:26px 0 40px; border-top:1px solid var(--stroke); background:#fff}

    @media (max-width: 1000px){
      .hero{grid-template-columns:1fr}
      .vitrine{min-height:320px}
      .vitrine-cards{grid-template-columns:repeat(2,1fr)}
      .cards{grid-template-columns:repeat(2,1fr)}
      .gallery{grid-template-columns:repeat(3,1fr)}
      .map-wrap{grid-template-columns:1fr}
    }
    @media (max-width: 680px){
      .vitrine-cards{grid-template-columns:1fr}
      .cards{grid-template-columns:1fr}
      .gallery{grid-template-columns:repeat(2,1fr)}
    }
  </style>
</head>
<body>

  {{-- NAV --}}
  <header>
  <div class="container nav">
    <div class="brand">ISI<b>FOOD</b><span style="opacity:.8"></span></div>

    @guest
      <div>
        <a class="btn" href="{{ route('login') }}">Se connecter</a>
        <a class="btn primary" href="{{ route('register') }}">Créer un compte</a>
      </div>
    @endguest

    @auth
      <div>
        <a class="btn" href="{{ route('admin.dashboard') }}">Aller au dashboard</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
          @csrf
          <button class="btn" type="submit">Se déconnecter</button>
        </form>
      </div>
    @endauth
  </div>
</header>


  <main class="container">

    {{-- HERO --}}
    <section class="hero">
      <div>
        <h1>Commandez. Savourez. <span style="color:var(--orange)">On livre</span> 🔥</h1>
        <p>
          Plateforme moderne pour gérer menus, commandes, paiements et livraisons.
          Tableau de bord clair, notifications temps réel et statistiques de ventes.
        </p>
        <div class="hero-actions">
          <a class="btn primary" href="{{ route('login') }}">Accéder au tableau de bord</a>
          <a class="btn" href="{{ route('register') }}">Ouvrir un compte • Restaurant</a>
        </div>
      </div>

      <aside class="vitrine">
        <div class="bg" aria-hidden="true"></div>
        <div class="vitrine-badge">Ouvert aujourd’hui • 11h–23h</div>
        <div class="vitrine-cards">
          <article class="mini-card">
            <img src="{{ asset('images/menu/pizza-2.jpg') }}" alt="Pizza">
            <div><h4>Pizza Maison</h4><small>Tomate, mozzarella, basilic</small></div>
          </article>
          <article class="mini-card">
            <img src="{{ asset('images/menu/burger.jpg') }}" alt="Burger">
            <div><h4>Burger Maison</h4><small>Steak 180g, cheddar, sauce</small></div>
          </article>
          <article class="mini-card">
            <img src="{{ asset('images/menu/Tacos.jpg') }}" alt="Tacos">
            <div><h4>Tacos Poulet</h4><small>Fait minute, très croustillant</small></div>
          </article>
        </div>
      </aside>
    </section>

    {{-- 3 points forts --}}
    <section class="section">
      <div class="cards">
        <div class="card reveal"><h3>📦 Commandes rapides</h3><p class="muted">Interface POS fluide, suivi en direct et attribution au livreur en 1 clic.</p></div>
        <div class="card reveal"><h3>📈 Statistiques</h3><p class="muted">CA journalier, top produits, clients fidèles et heures de pointe.</p></div>
        <div class="card reveal"><h3>🛵 Livraison optimisée</h3><p class="muted">Temps d’attente réduit, zones couvertes et notifications au client.</p></div>
      </div>
    </section>

    {{-- Galerie animée --}}
    <section class="section">
      <h2 style="margin:0 0 10px;color:var(--brown)">Nos indispensables</h2>
      <p class="muted" style="margin:0 0 14px">Quelques best-sellers de la carte</p>

      <div class="gallery">
        @php
          $galerie = [
            ['burger-frites.jpg','Burger frites'],
            ['pizza-2.jpg','Pizza 2'],
            ['pizza-margharita.jpg','Pizza margherita'],
            ['chawarma.jpg','Chawarma'],
            ['viande-fondue.jpg','Viande fondue'],
            ['Double-burger.jpg','Double burger'],
            ['toast-sandwich.jpg','Toast sandwich'],
            ['sandwich.jpg','Sandwich'],
          ];
        @endphp

        @foreach($galerie as [$img,$label])
          <figure class="reveal">
            <img src="{{ asset('images/menu/'.$img) }}" alt="{{ $label }}">
            <figcaption>{{ $label }}</figcaption>
          </figure>
        @endforeach
      </div>
    </section>

    {{-- Localisation (Leaflet) --}}
    <section class="section">
      <h2 style="margin:0 0 12px;color:var(--brown)">Où nous trouver ?</h2>
      <div class="map-wrap">
        <div id="map" class="reveal" aria-label="Carte de localisation"></div>
        <div class="map-card reveal">
          <h3 style="margin:0 0 8px;color:var(--brown)">ISI-FOOD • Resto</h3>
          <p class="muted" style="margin:0 0 8px">
            Adresse : HLM4 , Dakar <br>
            Ouverture : 11h – 23h, 7j/7
          </p>
          <p style="margin:0 0 10px">
            Téléphone : <a href="tel:+221770000000">+221 78 305 98 06</a><br>
            Email : <a href="mailto:contact@isi-food.sn">contact@isi-food.sn</a>
          </p>
          <a class="btn primary" target="_blank"
             href="https://www.google.com/maps/dir/?api=1&destination=14.6937,-17.4441">Itinéraire Google Maps</a>
        </div>
      </div>
    </section>

  </main>

  <footer>
    <div class="container">
      © {{ date('Y') }} ISI-FOOD · Tous droits réservés
    </div>
  </footer>

  <script>
    // Apparition au scroll (IntersectionObserver)
    const io = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(e.isIntersecting){ e.target.classList.add('reveal--in'); io.unobserve(e.target); }
      });
    },{threshold:.12});
    document.querySelectorAll('.reveal, .gallery figure').forEach(el=>io.observe(el));

    // Parallax léger sur la vitrine (au scroll)
    const bg = document.querySelector('.vitrine .bg');
    const parallax = ()=>{
      const r = bg?.closest('.vitrine')?.getBoundingClientRect();
      if(!r) return;
      const visible = Math.max(0, Math.min(1, (window.innerHeight - r.top) / (window.innerHeight + r.height)));
      const y = (visible * 18) - 9; // -9px à +9px
      bg.style.transform = `translateY(${y}px)`;
    };
    window.addEventListener('scroll', parallax, {passive:true}); parallax();

    // Init Leaflet (coordonnées = Dakar centre ; remplace par les tiennes si besoin)
    document.addEventListener('DOMContentLoaded', function(){
      const lat = 14.6937, lng = -17.4441; // Dakar Plateau (exemple)
      const map = L.map('map', {scrollWheelZoom:false}).setView([lat, lng], 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
      }).addTo(map);
      const marker = L.marker([lat, lng]).addTo(map);
      marker.bindPopup('<b>ISI-FOOD</b><br>Ouvert 11h–23h').openPopup();
      // Ajuste la taille quand la section devient visible
      setTimeout(()=>map.invalidateSize(), 300);
    });
  </script>
</body>
</html>
