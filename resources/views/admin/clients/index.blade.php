@extends('layouts.admin')

@section('title','Clients')

@section('content')
<div class="wrap">
  <div class="top"><h1>👥 Clients</h1></div>

  <div class="card">
    <table>
      <thead><tr><th>Nom</th><th>Email</th><th>Créé</th></tr></thead>
      <tbody>
      @php $clients = \App\Models\User::orderBy('created_at','desc')->paginate(12); @endphp
      @forelse($clients as $u)
        <tr>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td>{{ optional($u->created_at)->format('d/m/Y H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="3" class="muted">Aucun client.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div style="margin-top:10px">{{ $clients->links() }}</div>
  </div>
</div>
@endsection
