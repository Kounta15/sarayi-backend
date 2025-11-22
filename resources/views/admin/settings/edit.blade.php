@extends('layouts.admin')

@section('title','Paramètres')

@section('content')
<div class="wrap">
  <div class="top"><h1>⚙️ Paramètres</h1></div>
  @if(session('ok')) <p class="muted">{{ session('ok') }}</p> @endif

  <div class="card">
    <form method="POST" action="{{ route('admin.settings.update') }}">
      @csrf
      <div class="grid">
        <div>
          <label>Nom du restaurant</label>
          <input class="inp" name="restaurant_name" value="{{ old('restaurant_name',$settings['restaurant_name']) }}" required>
        </div>
        <div>
          <label>Téléphone</label>
          <input class="inp" name="phone" value="{{ old('phone',$settings['phone']) }}">
        </div>
        <div>
          <label>Email</label>
          <input class="inp" type="email" name="email" value="{{ old('email',$settings['email']) }}">
        </div>
        <div>
          <label>Horaires</label>
          <input class="inp" name="opening_hours" value="{{ old('opening_hours',$settings['opening_hours']) }}">
        </div>
        <div class="grid-1" style="grid-column:1 / -1">
          <label>Adresse</label>
          <input class="inp" name="address" value="{{ old('address',$settings['address']) }}">
        </div>
      </div>
      <div class="row" style="margin-top:12px">
        <button class="btn">Enregistrer</button>
      </div>
    </form>
  </div>
</div>
@endsection
