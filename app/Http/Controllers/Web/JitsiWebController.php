<?php

// ════════════════════════════════════════════════════════════════════════════
//  app/Http/Controllers/Web/JitsiWebController.php
//
//  CORRECTION : le fichier fourni dans le zip contenait la classe
//  PatientDashboardController (mauvais fichier) au lieu de JitsiWebController.
//  Ce controller est requis par web.php : Route::get('/jitsi', [..., 'index'])
// ════════════════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JitsiWebController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Page de teleconsultation Jitsi.
     * Route : GET /jitsi  →  jitsi
     *
     * Attend un ?rdv_id=X dans la query string pour charger le contexte
     * du rendez-vous. Fonctionne sans paramètre (accès direct par lien partagé).
     */
    public function index(Request $request)
    {
        $user      = Auth::user();
        $rdv       = null;
        $roomName  = null;
        $roomToken = null;

        if ($request->filled('rdv_id')) {
            $rdv = RendezVous::with(['patient.user', 'proSante.user'])
                ->findOrFail($request->rdv_id);

            // Nom de salle stable : rdv-{id}-{date}
            $roomName = 'rdv-' . $rdv->id . '-' . Carbon::parse($rdv->date_heure)->format('Ymd');
        }

        // Token JWT Jitsi (si JitsiTokenController est disponible)
        if ($roomName) {
            try {
                /** @var \App\Http\Controllers\Api\JitsiTokenController $tokenCtrl */
                $tokenCtrl = app(\App\Http\Controllers\Api\JitsiTokenController::class);
                $tokenReq  = Request::create('/api/jitsi/token', 'GET', ['room' => $roomName]);
                $tokenReq->setUserResolver(fn() => $user);
                $tokenResponse = $tokenCtrl->generate($tokenReq);
                $tokenData     = $tokenResponse->getData(true);
                $roomToken     = $tokenData['token'] ?? null;
            } catch (\Throwable) {
                // JitsiTokenController non encore implémenté : on continue sans token
            }
        }

        return view('teleconsultation.jitsi', [
            'user'      => $user,
            'rdv'       => $rdv,
            'roomName'  => $roomName ?? ('room-' . now()->format('YmdHis')),
            'roomToken' => $roomToken,
            'jitsiDomain' => config('services.jitsi.domain', 'meet.jit.si'),
        ]);
    }
}