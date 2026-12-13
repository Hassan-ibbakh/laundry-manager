<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthLaundry
{
    public function handle(Request $request, Closure $next)
    {
        $laundry = auth('laundry')->user();

        if (! $laundry) {
            return redirect()->route('laundry.login');
        }

        // Un compte désactivé par l'administration perd l'accès immédiatement,
        // même si sa session (ou « se souvenir de moi ») est encore valide.
        if (! $laundry->is_active) {
            Auth::guard('laundry')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('laundry.login')->withErrors([
                'email' => 'حسابك غير مفعل. تواصل مع الإدارة.',
            ]);
        }

        return $next($request);
    }
}
