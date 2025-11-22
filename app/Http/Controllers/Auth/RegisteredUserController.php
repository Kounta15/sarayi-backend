<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
   public function store(Request $request)
{
    // ...
$data = $request->validate([
    'nom' => ['nullable','string','max:120'],
    'prenom' => ['nullable','string','max:120'],
    'name' => ['nullable','string','max:240'],
    'email' => ['required','string','lowercase','email','max:255','unique:'.User::class],
    'telephone' => ['nullable','string','max:60'],
    'phone' => ['nullable','string','max:60'],
    'adresse_defaut' => ['nullable','string','max:255'],
    'address' => ['nullable','string','max:255'],
    'role' => ['nullable','in:client,admin,livreur'], // visible seulement pour un admin (voir vue)
    'password' => ['required','confirmed', Rules\Password::defaults()],
]);

// mapping tolérant
$nom    = $data['nom'] ?? null;
$prenom = $data['prenom'] ?? null;
$name   = $data['name'] ?? null;
$tel    = $data['telephone'] ?? ($data['phone'] ?? null);
$addr   = $data['adresse_defaut'] ?? ($data['address'] ?? null);

if ((!$nom && !$prenom) && $name) {
    $parts = preg_split('/\s+/', trim($name), 2);
    $prenom = $parts[0] ?? null;
    $nom = $parts[1] ?? ($nom ?? $name);
}

$user = User::create([
    'nom'            => $nom,
    'prenom'         => $prenom,
    'email'          => $data['email'],
    'password'       => bcrypt($data['password']),
    'telephone'      => $tel,
    'adresse_defaut' => $addr,
    // alias
    'name'    => $name ?? trim(($prenom ? $prenom.' ' : '').($nom ?? '')),
    'phone'   => $tel,
    'address' => $addr,
    // colonne locale (optionnelle)
    'role'    => 'CLIENT',
]);

// rôle Spatie : défaut = client.
// Un admin connecté peut choisir 'admin' ou 'livreur' depuis la vue.
$spatieRole = 'client';
if (auth()->check() && auth()->user()->hasRole('admin') && !empty($data['role'])) {
    $spatieRole = $data['role'];
}
$user->assignRole($spatieRole);

Auth::login($user);
return redirect()->intended(route('menu'));
}
}
