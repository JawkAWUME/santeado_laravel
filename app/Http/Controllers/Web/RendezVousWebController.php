<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\ProSante;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class CalendarRendezvousController extends Controller
{
    /**
     * Constructeur
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:patient');
    }

    /**
     * Afficher la page du calendrier de rendez-vous
     */
    public function index()
    {
        $user = Auth::user();
        
        // Récupérer les rendez-vous du patient
        $rendezVous = RendezVous::with('proSante.user')
            ->where('patient_id', $user->id)
            ->orderBy('date_heure', 'asc')
            ->get();
        
        // Récupérer les professionnels pour le select
        $professionnels = ProSante::with('user')
            ->where('enabled', true)
            ->orderBy('specialite')
            ->get();
        
        // Transformer les rendez-vous pour FullCalendar
        $events = $this->transformerRendezVousEnEvents($rendezVous);
        
        return view('patient.calendar-rendezvous', [
            'user' => $user,
            'professionnels' => $professionnels,
            'events' => json_encode($events),
        ]);
    }

    /**
     * Récupérer les rendez-vous (format FullCalendar)
     */
    public function getEvents(Request $request): JsonResponse
    {
        $request->validate([
            'start' => 'nullable|date',
            'end' => 'nullable|date',
        ]);

        $user = Auth::user();
        
        $query = RendezVous::with('proSante.user')
            ->where('patient_id', $user->id);
        
        // Filtrer par période si spécifiée
        if ($request->filled(['start', 'end'])) {
            $query->whereBetween('date_heure', [
                Carbon::parse($request->start),
                Carbon::parse($request->end)
            ]);
        }
        
        $rendezVous = $query->get();
        $events = $this->transformerRendezVousEnEvents($rendezVous);
        
        return response()->json($events);
    }

    /**
     * Filtrer les rendez-vous
     */
    public function filter(Request $request): JsonResponse
    {
        $request->validate([
            'nom_pro' => 'nullable|string',
            'date' => 'nullable|date',
            'statut' => 'nullable|string|in:EN_ATTENTE,CONFIRMÉ,ANNULÉ,RÉALISÉ',
        ]);

        $user = Auth::user();
        
        $query = RendezVous::with('proSante.user')
            ->where('patient_id', $user->id);
        
        // Filtre par nom du professionnel
        if ($request->filled('nom_pro')) {
            $query->whereHas('proSante.user', function ($q) use ($request) {
                $q->where('nom', 'like', '%' . $request->nom_pro . '%')
                  ->orWhere('prenom', 'like', '%' . $request->nom_pro . '%');
            });
        }
        
        // Filtre par date
        if ($request->filled('date')) {
            $query->whereDate('date_heure', Carbon::parse($request->date));
        }
        
        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }
        
        $rendezVous = $query->get();
        $events = $this->transformerRendezVousEnEvents($rendezVous);
        
        return response()->json([
            'success' => true,
            'data' => $events,
            'count' => $rendezVous->count(),
        ]);
    }

    /**
     * Créer un nouveau rendez-vous
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'pro_sante_id' => 'required|exists:pro_santes,id',
            'date_heure' => 'required|date',
            'motif' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        
        // Vérifier que le professionnel est disponible à cette date
        $existingRdv = RendezVous::where('pro_sante_id', $request->pro_sante_id)
            ->where('date_heure', Carbon::parse($request->date_heure))
            ->where('statut', '!=', 'ANNULÉ')
            ->exists();
        
        if ($existingRdv) {
            return response()->json([
                'success' => false,
                'message' => 'Le professionnel n\'est pas disponible à cette date et heure',
            ], 422);
        }
        
        $rendezVous = RendezVous::create([
            'patient_id' => $user->id,
            'pro_sante_id' => $request->pro_sante_id,
            'date_heure' => Carbon::parse($request->date_heure),
            'motif' => $request->motif ?? 'Consultation',
            'notes' => $request->notes,
            'statut' => 'EN_ATTENTE',
            'created_by' => $user->id,
        ]);
        
        // Charger les relations pour l'affichage
        $rendezVous->load('proSante.user');
        
        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous créé avec succès',
            'data' => $this->transformerRendezVousEnEvent($rendezVous),
        ], 201);
    }

    /**
     * Mettre à jour un rendez-vous
     */
    public function update(Request $request, $id): JsonResponse
    {
        $request->validate([
            'date_heure' => 'nullable|date',
            'motif' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'statut' => 'nullable|string|in:EN_ATTENTE,CONFIRMÉ,ANNULÉ,RÉALISÉ',
        ]);

        $user = Auth::user();
        
        $rendezVous = RendezVous::where('patient_id', $user->id)
            ->findOrFail($id);
        
        // Si on modifie la date, vérifier la disponibilité
        if ($request->filled('date_heure')) {
            $existingRdv = RendezVous::where('pro_sante_id', $rendezVous->pro_sante_id)
                ->where('id', '!=', $id)
                ->where('date_heure', Carbon::parse($request->date_heure))
                ->where('statut', '!=', 'ANNULÉ')
                ->exists();
            
            if ($existingRdv) {
                return response()->json([
                    'success' => false,
                    'message' => 'Le professionnel n\'est pas disponible à cette date et heure',
                ], 422);
            }
            
            $rendezVous->date_heure = Carbon::parse($request->date_heure);
        }
        
        if ($request->filled('motif')) {
            $rendezVous->motif = $request->motif;
        }
        
        if ($request->filled('notes')) {
            $rendezVous->notes = $request->notes;
        }
        
        if ($request->filled('statut')) {
            $rendezVous->statut = $request->statut;
        }
        
        $rendezVous->save();
        $rendezVous->load('proSante.user');
        
        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous mis à jour avec succès',
            'data' => $this->transformerRendezVousEnEvent($rendezVous),
        ]);
    }

    /**
     * Annuler un rendez-vous
     */
    public function cancel($id): JsonResponse
    {
        $user = Auth::user();
        
        $rendezVous = RendezVous::where('patient_id', $user->id)
            ->findOrFail($id);
        
        // On ne peut annuler que les rendez-vous en attente ou confirmés
        if (!in_array($rendezVous->statut, ['EN_ATTENTE', 'CONFIRMÉ'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ce rendez-vous ne peut pas être annulé',
            ], 422);
        }
        
        $rendezVous->statut = 'ANNULÉ';
        $rendezVous->save();
        $rendezVous->load('proSante.user');
        
        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous annulé avec succès',
            'data' => $this->transformerRendezVousEnEvent($rendezVous),
        ]);
    }

    /**
     * Supprimer un rendez-vous
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::user();
        
        $rendezVous = RendezVous::where('patient_id', $user->id)
            ->findOrFail($id);
        
        $rendezVous->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous supprimé avec succès',
        ]);
    }

    /**
     * Récupérer les créneaux disponibles pour un professionnel
     */
    public function creneauxDisponibles(Request $request, $proSanteId): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = Carbon::parse($request->date);
        
        // Récupérer les créneaux déjà réservés
        $creneauxReserves = RendezVous::where('pro_sante_id', $proSanteId)
            ->whereDate('date_heure', $date)
            ->where('statut', '!=', 'ANNULÉ')
            ->pluck('date_heure')
            ->map(function ($dateTime) {
                return Carbon::parse($dateTime)->format('H:i');
            })
            ->toArray();
        
        // Heures de travail par défaut (8h-18h)
        $heureDebut = 8;
        $heureFin = 18;
        $dureeCreneau = 30; // minutes
        
        $creneauxDisponibles = [];
        $heureCourante = $date->copy()->setHour($heureDebut)->setMinute(0);
        
        while ($heureCourante->hour < $heureFin) {
            $formatHeure = $heureCourante->format('H:i');
            
            if (!in_array($formatHeure, $creneauxReserves)) {
                $creneauxDisponibles[] = $formatHeure;
            }
            
            $heureCourante->addMinutes($dureeCreneau);
        }
        
        return response()->json([
            'success' => true,
            'date' => $date->format('Y-m-d'),
            'creneaux_disponibles' => $creneauxDisponibles,
        ]);
    }

    /**
     * Transformer un rendez-vous en événement FullCalendar
     */
    private function transformerRendezVousEnEvent($rendezVous): array
    {
        $dateHeure = Carbon::parse($rendezVous->date_heure);
        $endDate = $dateHeure->copy()->addHour(); // Durée par défaut: 1 heure
        
        return [
            'id' => $rendezVous->id,
            'title' => $rendezVous->proSante->user->prenom . ' ' . $rendezVous->proSante->user->nom 
                     . ' - ' . $rendezVous->proSante->specialite,
            'start' => $dateHeure->toIso8601String(),
            'end' => $endDate->toIso8601String(),
            'extendedProps' => [
                'nomPro' => $rendezVous->proSante->user->prenom . ' ' . $rendezVous->proSante->user->nom,
                'proSanteId' => $rendezVous->pro_sante_id,
                'statut' => $rendezVous->statut,
                'motif' => $rendezVous->motif,
                'notes' => $rendezVous->notes,
                'specialite' => $rendezVous->proSante->specialite,
            ],
            'backgroundColor' => $this->getCouleurStatut($rendezVous->statut),
            'borderColor' => $this->getCouleurBordureStatut($rendezVous->statut),
            'textColor' => '#ffffff',
        ];
    }

    /**
     * Transformer une collection de rendez-vous en événements FullCalendar
     */
    private function transformerRendezVousEnEvents($rendezVous): array
    {
        return $rendezVous->map(function ($rdv) {
            return $this->transformerRendezVousEnEvent($rdv);
        })->toArray();
    }

    /**
     * Obtenir la couleur de fond selon le statut
     */
    private function getCouleurStatut($statut): string
    {
        $couleurs = [
            'EN_ATTENTE' => '#f59e0b', // Orange
            'CONFIRMÉ' => '#10b981',   // Vert
            'ANNULÉ' => '#6b7280',     // Gris
            'RÉALISÉ' => '#3b82f6',    // Bleu
        ];
        
        return $couleurs[$statut] ?? '#3b82f6';
    }

    /**
     * Obtenir la couleur de bordure selon le statut
     */
    private function getCouleurBordureStatut($statut): string
    {
        $couleurs = [
            'EN_ATTENTE' => '#d97706',
            'CONFIRMÉ' => '#059669',
            'ANNULÉ' => '#4b5563',
            'RÉALISÉ' => '#2563eb',
        ];
        
        return $couleurs[$statut] ?? '#2563eb';
    }

    /**
     * Obtenir le texte du statut
     */
    private function getStatutText($statut): string
    {
        $statuts = [
            'EN_ATTENTE' => 'En attente',
            'CONFIRMÉ' => 'Confirmé',
            'ANNULÉ' => 'Annulé',
            'RÉALISÉ' => 'Réalisé',
        ];
        
        return $statuts[$statut] ?? $statut;
    }
}