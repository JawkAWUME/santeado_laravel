<?php

namespace App\Http\Middleware;

use App\Enums\RoleUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // ✅ FIX : $user->role est un Enum — on compare la valeur string
        $userRole = $user->role instanceof RoleUser
            ? $user->role->value   // → 'PATIENT', 'ADMIN', 'PRO_SANTE'
            : (string) $user->role;

        if ($userRole !== $role) {
            // Rediriger vers le bon dashboard selon le rôle réel
            // plutôt que de renvoyer au login
            return redirect()->route('home');
        }

        return $next($request);
    }
}