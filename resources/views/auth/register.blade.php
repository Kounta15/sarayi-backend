<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un compte</title>
  <style>
    :root{--line:#ead7c8;--paper:#fff;--muted:#6b5246;--brown:#6b3e2e;--brown2:#8a513b}
    *{box-sizing:border-box} body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto;background:#faf7f4;color:#1b120c}
    .wrap{max-width:460px;margin:40px auto;padding:0 16px}
    .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:18px}
    h1{margin:0 0 14px;color:var(--brown);font-size:22px}
    label{font-size:13px;color:var(--muted)}
    input,select{width:100%;height:42px;padding:0 12px;border:1px solid var(--line);border-radius:10px;background:#fff}
    .row{display:grid;gap:10px}
    .btn{height:42px;padding:0 16px;border:0;border-radius:10px;background:linear-gradient(90deg,var(--brown),var(--brown2));color:#fff;font-weight:700;cursor:pointer}
    .muted{color:var(--muted);font-size:12px}
    .toplink{display:inline-block;margin-bottom:10px;font-size:14px;color:var(--brown);text-decoration:none}
    ul.errors{margin:0 0 12px;padding:10px 14px;border:1px solid #facc15;background:#fffbeb;border-radius:10px}
    ul.errors li{font-size:13px}
  </style>
</head>
<body>
  <div class="wrap">
    <a class="toplink" href="{{ route('login') }}">Déjà inscrit ? Se connecter</a>
    <div class="card">
      <h1>Créer un compte</h1>

      @if ($errors->any())
        <ul class="errors">
          @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
      @endif

      <form method="POST" action="{{ route('register') }}" class="row">
        @csrf

        <div>
          <label for="name">Nom</label>
          <input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        </div>

        <div>
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        </div>

        <div>
          <label for="phone">Téléphone</label>
          <input id="phone" name="phone" value="{{ old('phone', '') }}" autocomplete="tel">
        </div>

        <div>
          <label for="address">Adresse</label>
          <input id="address" name="address" value="{{ old('address', '') }}" autocomplete="street-address">
        </div>

        {{-- Sélecteur de rôle sécurisé : public = Client seulement ; Admin visible pour un admin connecté --}}

    {{-- Rôle : visible uniquement pour un admin déjà connecté --}}
@auth
  @if(auth()->user()->hasRole('admin'))
    <div>
      <label for="role">Rôle</label>
      <select id="role" name="role">
        <option value="client" {{ old('role')==='client'?'selected':'' }}>Client</option>
        <option value="admin"  {{ old('role')==='admin'?'selected':'' }}>Admin</option>
        <option value="livreur"{{ old('role')==='livreur'?'selected':'' }}>Livreur</option>
      </select>
      <div class="muted">Par défaut, les comptes sont “Client”.</div>
    </div>
  @endif
@else
  {{-- Visiteur : impose "client" --}}
  <input type="hidden" name="role" value="client">
@endauth



        <div>
          <label for="password">Mot de passe</label>
          <input id="password" type="password" name="password" required autocomplete="new-password">
        </div>

        <div>
          <label for="password_confirmation">Confirmer</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <div>
          <button class="btn" type="submit">Créer mon compte</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
