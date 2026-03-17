<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Enums\RoleUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeWebController extends Controller
{
    /**
     * Page OnBoarding — vue publique.
     */
    public function boarding()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('home.boarding');
    }

    /**
     * Dashboard principal — dispatche vers la bonne vue selon le rôle.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // ✅ FIX : $user->role est un Enum RoleUser, pas une string
        // La comparaison === 'PATIENT' échoue toujours → utiliser l'Enum
        $role = $user->role instanceof RoleUser
            ? $user->role
            : RoleUser::from($user->role);

        // ── PATIENT ──────────────────────────────────────────────
        if ($role === RoleUser::PATIENT) {
            return view('patient.home', [
                'user' => $user,
            ]);
        }

        // ── PRO_SANTE ─────────────────────────────────────────────
        if ($role === RoleUser::PRO_SANTE) {
            $proSante      = $user->proSante;
            $rdvAujourdhui = $proSante
                ? $proSante->rendezVous()
                    ->whereDate('date_heure', today())
                    ->with('patient.user')
                    ->orderBy('date_heure')
                    ->get()
                : collect();

            return view('pro.tournee-optimisee', [
                'user'          => $user,
                'proSante'      => $proSante,
                'rdvAujourdhui' => $rdvAujourdhui,
            ]);
        }

        // ── ADMIN ─────────────────────────────────────────────────
        if ($role === RoleUser::ADMIN) {
            return redirect()->route('admin.dashboard');
        }

        // ── Fallback ──────────────────────────────────────────────
        Auth::logout();
        return redirect()->route('login')
            ->withErrors(['role' => 'Rôle non reconnu. Veuillez contacter l\'administrateur.']);
    }
}