<?php

namespace App\Http\Responses\Auth;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();
        if ($user->hasRole('ADMIN'))     return redirect()->route('dashboard');
        if ($user->hasRole('COOK'))      return redirect()->route('commandes.board');
        if ($user->hasRole('DELIVERY'))  return redirect()->route('livraisons.index');
        if ($user->hasRole('CASHIER'))   return redirect()->route('commandes.pos');
        return redirect()->route('dashboard');
    }
}
