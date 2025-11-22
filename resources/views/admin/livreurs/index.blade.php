@extends('layouts.admin')
@section('title','Livreurs')
@section('content')
<div class="wrap">
  <div class="top">
    <h1>🛵 Livreurs</h1>
    <form method="GET" class="bar">
      <input class="inp" name="q" value="{{ $q }}" placeholder="Recherche nom / téléphone">
      <button class="btn">Rechercher</button>
      @if($q)<a class="a" href="{{ route('admin.livreurs.index') }}">Réinitialiser</a>@endif
    </form>
  </div>

  @if(session('ok')) <p class="muted">{{ session('ok') }}</p> @endif

  <div class="card" style="margin-bottom:12px">
    <form method="POST" class="grid" action="{{ route('admin.livreurs.store') }}">
      @csrf
      <input class="inp" name="name" placeholder="Nom" required>
      <input class="inp" name="phone" placeholder="Téléphone">
      <input class="inp" name="vehicle" placeholder="Véhicule (Scooter, Moto…)">
      <button class="btn" type="submit">Ajouter</button>
    </form>
  </div>

  <div class="card">
    <table>
      <thead><tr><th>Nom</th><th>Téléphone</th><th>Véhicule</th><th>Actions</th></tr></thead>
      <tbody>
        @forelse($drivers as $d)
          <tr>
            <td>{{ $d->name }}</td>
            <td>{{ $d->phone }}</td>
            <td>{{ $d->vehicle }}</td>
            <td>
              <form method="POST" action="{{ route('admin.livreurs.destroy', $d->id) }}"
                    onsubmit="return confirm('Supprimer ce livreur ?')">
                @csrf @method('DELETE')
                <button class="a" type="submit" style="color:#a11212">Supprimer</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="muted">Aucun livreur.</td></tr>
        @endforelse
      </tbody>
    </table>
    <div style="margin-top:10px">{{ $drivers->links() }}</div>
  </div>
</div>
@endsection
