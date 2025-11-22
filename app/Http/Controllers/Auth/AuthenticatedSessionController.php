<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la vue de connexion.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Traite la connexion.
     */
    public function store(LoginRequest $request)
    {
        // Breeze fournit cette méthode sur LoginRequest
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        // CIBLE par défaut = menu (client)
        $default = route('menu');

        // Si admin (Spatie), on force le dashboard admin
        if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
            $default = route('admin.dashboard');
        }

        // (Filet de sécurité si tu gardes encore la colonne 'role' en BDD)
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            $default = route('admin.dashboard');
        }

        // Redirige vers l’URL "intended" (si l’utilisateur venait d’une page protégée),
        // sinon vers la cible par défaut décidée ci-dessus.
        return redirect()->intended($default);
    }

    /**
     * Déconnexion.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
