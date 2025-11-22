<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <style>
    :root{
      --bg:#faf7f4; --paper:#fff; --line:#ead7c8;
      --ink:#1b120c; --muted:#6b5246;
      --brown:#6b3e2e; --brown2:#8a513b;
      --error:#b91c1c; --ok:#166534;
    }
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Inter,Arial,sans-serif;background:var(--bg);color:var(--ink)}
    .wrap{max-width:460px;margin:56px auto;padding:0 16px}
    .logo{display:flex;align-items:center;gap:10px;justify-content:center;margin-bottom:18px;color:var(--brown)}
    .card{background:var(--paper);border:1px solid var(--line);border-radius:16px;padding:22px;box-shadow:0 10px 30px rgba(0,0,0,.03)}
    h1{margin:0 0 8px;font-size:26px;color:var(--brown)}
    .sub{margin:0 0 14px;color:var(--muted);font-size:14px}
    label{display:block;font-size:13px;color:var(--muted);margin:0 0 6px}
    .field{position:relative}
    input[type=email],input[type=password]{
      width:100%;height:44px;padding:0 44px 0 12px;border:1px solid var(--line);
      border-radius:12px;background:#fff;font-size:15px;outline:none;
    }
    input:focus{border-color:var(--brown2);box-shadow:0 0 0 4px #8a513b1a}
    .toggle{
      position:absolute;right:8px;top:50%;transform:translateY(-50%);
      border:0;background:#f8f5f2;border-radius:8px;padding:6px 10px;cursor:pointer;color:#5b463d
    }
    .row{display:grid;gap:14px}
    .actions{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:4px}
    .check{display:flex;align-items:center;gap:8px;font-size:14px;color:var(--muted)}
    .btn{
      height:44px;padding:0 16px;border:0;border-radius:12px;
      background:linear-gradient(90deg,var(--brown),var(--brown2));color:#fff;
      font-weight:700;cursor:pointer
    }
    .btn:active{transform:translateY(1px)}
    .link, .link:visited{color:var(--brown);text-decoration:none;font-weight:600}
    .muted{color:var(--muted);font-size:14px}
    .topline{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
    .errors{margin:0 0 14px;padding:10px 12px;border:1px solid #fecaca;background:#fff1f2;color:var(--error);border-radius:12px;font-size:14px}
    .flash{margin:0 0 14px;padding:10px 12px;border:1px solid #bbf7d0;background:#f0fdf4;color:var(--ok);border-radius:12px;font-size:14px}
    .footer{margin-top:12px;text-align:center;color:var(--muted);font-size:14px}
  </style>
</head>
<body>
  <div class="wrap">

    <div class="logo">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
        <path d="M5 8h14M5 12h14M5 16h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      <strong></strong>
    </div>

    <div class="card">
      <div class="topline">
        <div>
          <h1>Se connecter</h1>
          <p class="sub"></p>
        </div>
        <a class="link" href="{{ route('home') }}">Accueil</a>
      </div>

      @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="errors">
          @foreach ($errors->all() as $e)
            <div>• {{ $e }}</div>
          @endforeach
        </div>
      @endif

      <form method="POST" action="{{ url('/login') }}" class="row">
        @csrf

        <div>
          <label for="email">Email</label>
          <div class="field">
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="vous@exemple.com">
          </div>
        </div>

        <div>
          <label for="password">Mot de passe</label>
          <div class="field">
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            <button class="toggle" type="button" aria-label="Afficher le mot de passe" onclick="
              const p=document.getElementById('password');
              p.type = p.type==='password' ? 'text' : 'password';
              this.textContent = p.type==='password' ? 'Afficher' : 'Masquer';
            ">Afficher</button>
          </div>
        </div>

        <div class="actions">
          <label class="check">
            <input type="checkbox" name="remember"> Se souvenir de moi
          </label>
          <button class="btn" type="submit">Connexion</button>
        </div>
      </form>

      <div class="footer">
        Pas de compte ?
        <a class="link" href="{{ route('register') }}">Créer un compte</a>
      </div>
    </div>
  </div>
</body>
</html>
