<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Patient;
use App\Models\ProSante;
use App\Http\Requests\RendezVous\StoreRendezVousRequest;
use App\Http\Requests\RendezVous\UpdateRendezVousRequest;
use App\Services\RendezVousService;
use App\Repositories\RendezVousRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    protected $rendezVousService;
    protected $rendezVousRepository;

    public function __construct(
        RendezVousService $rendezVousService,
        RendezVousRepository $rendezVousRepository
    ) {
        $this->middleware('auth:sanctum');
        $this->rendezVousService = $rendezVousService;
        $this->rendezVousRepository = $rendezVousRepository;
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous",
     *     summary="Liste des rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="patient_id",
     *         in="query",
     *         description="Filtrer par patient",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="pro_sante_id",
     *         in="query",
     *         description="Filtrer par professionnel de santé",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filtrer par statut",
     *         @OA\Schema(type="string", enum={"EN_ATTENTE", "VALIDÉ", "ANNULÉ", "NON_HONORE"})
     *     ),
     *     @OA\Parameter(
     *         name="date_from",
     *         in="query",
     *         description="Date de début",
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Parameter(
     *         name="date_to",
     *         in="query",
     *         description="Date de fin",
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des rendez-vous"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $patientId = $request->query('patient_id');
        $proSanteId = $request->query('pro_sante_id');
        $statut = $request->query('statut');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = RendezVous::with(['patient.user', 'proSante.user']);

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        if ($proSanteId) {
            $query->where('pro_sante_id', $proSanteId);
        }

        if ($statut) {
            $query->where('statut', $statut);
        }

        if ($dateFrom) {
            $query->whereDate('date_heure', '>=', Carbon::parse($dateFrom));
        }

        if ($dateTo) {
            $query->whereDate('date_heure', '<=', Carbon::parse($dateTo));
        }

        $rendezVous = $query->orderBy('date_heure', 'asc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $rendezVous
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/rendez-vous",
     *     summary="Créer un nouveau rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/StoreRendezVousRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Rendez-vous créé"
     *     )
     * )
     */
    public function store(StoreRendezVousRequest $request): JsonResponse
    {
        try {
            $rendezVous = $this->rendezVousService->creerRendezVous($request->validated());

            // Émettre l'événement
            event(new \App\Events\RendezVousPlanifie($rendezVous));

            return response()->json([
                'success' => true,
                'message' => 'Rendez-vous créé avec succès',
                'data' => $rendezVous->load(['patient.user', 'proSante.user'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/{id}",
     *     summary="Afficher un rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails du rendez-vous"
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $rendezVous = RendezVous::with(['patient.user', 'proSante.user'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $rendezVous
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/rendez-vous/{id}",
     *     summary="Mettre à jour un rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(ref="#/components/schemas/UpdateRendezVousRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rendez-vous mis à jour"
     *     )
     * )
     */
    public function update(UpdateRendezVousRequest $request, $id): JsonResponse
    {
        $rendezVous = RendezVous::findOrFail($id);
        
        $validated = $request->validated();
        $rendezVous->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous mis à jour avec succès',
            'data' => $rendezVous->load(['patient.user', 'proSante.user'])
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/rendez-vous/{id}",
     *     summary="Supprimer un rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rendez-vous supprimé"
     *     )
     * )
     */
    public function destroy($id): JsonResponse
    {
        $rendezVous = RendezVous::findOrFail($id);
        $rendezVous->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous supprimé avec succès'
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/rendez-vous/{id}/annuler",
     *     summary="Annuler un rendez-vous",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Rendez-vous annulé"
     *     )
     * )
     */
    public function annuler($id): JsonResponse
    {
        $this->rendezVousService->annulerRendezVous($id);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous annulé avec succès'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/patient/{patientId}",
     *     summary="Rendez-vous d'un patient",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="patientId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="futurs",
     *         in="query",
     *         description="Seulement les rendez-vous futurs",
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des rendez-vous du patient"
     *     )
     * )
     */
    public function byPatient($patientId, Request $request): JsonResponse
    {
        $futurs = $request->query('futurs', false);

        $query = RendezVous::with('proSante.user')
            ->where('patient_id', $patientId);

        if ($futurs) {
            $query->where('date_heure', '>=', now());
        }

        $rendezVous = $query->orderBy('date_heure', 'asc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $rendezVous
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/pro/{proSanteId}/creneaux-disponibles",
     *     summary="Créneaux disponibles pour un professionnel",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="proSanteId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         required=true,
     *         description="Date au format YYYY-MM-DD",
     *         @OA\Schema(type="string", format="date")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des créneaux disponibles"
     *     )
     * )
     */
    // public function creneauxDisponibles($proSanteId, Request $request): JsonResponse
    // {
    //     $request->validate([
    //         'date' => 'required|date',
    //     ]);

    //     $date = Carbon::parse($request->date);
    //     $creneaux = $this->rendezVousService->getCreneauxDisponibles($proSanteId, $date);

    //     return response()->json([
    //         'success' => true,
    //         'date' => $date->format('Y-m-d'),
    //         'creneaux_disponibles' => array_map(function ($creneau) {
    //             return $creneau->format('H:i');
    //         }, $creneaux),
    //     ]);
    // }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/pro/{proSanteId}/statistiques-hebdo",
     *     summary="Statistiques hebdomadaires d'un professionnel",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="proSanteId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statistiques hebdomadaires"
     *     )
     * )
     */
    public function statistiquesHebdo($proSanteId): JsonResponse
    {
        $statistiques = $this->rendezVousService->statistiquesHebdo($proSanteId);

        return response()->json([
            'success' => true,
            'data' => $statistiques
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/pro/{proSanteId}/carte-patients",
     *     summary="Carte des patients pour un professionnel",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="proSanteId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Coordonnées des patients"
     *     )
     * )
     */
    public function cartePatients($proSanteId): JsonResponse
    {
        $rendezVous = RendezVous::with('patient.user')
            ->where('pro_sante_id', $proSanteId)
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure', 'asc')
            ->get();

        $patients = $rendezVous->map(function ($rdv) {
            return [
                'nom' => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                'lat' => $rdv->patient->latitude,
                'lon' => $rdv->patient->longitude,
                'rdv' => $rdv->date_heure->format('d/m/Y H:i'),
                'adresse' => $rdv->patient->user->adresse,
                'telephone' => $rdv->patient->user->numero_telephone,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $patients
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/rendez-vous/pro/{proSanteId}/optimiser-tournee",
     *     summary="Optimiser la tournée d'un professionnel",
     *     tags={"Rendez-vous"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="proSanteId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Tournée optimisée"
     *     )
     * )
     */
    public function optimiserTournee($proSanteId): JsonResponse
    {
        $rendezVous = RendezVous::with('patient')
            ->where('pro_sante_id', $proSanteId)
            ->where('date_heure', '>=', now())
            ->orderBy('date_heure', 'asc')
            ->get();

        // Simplification: pour l'exemple, retourner les rendez-vous groupés par jour
        $tournee = $rendezVous->groupBy(function ($rdv) {
            return $rdv->date_heure->format('Y-m-d');
        })->map(function ($rdvs) {
            return [
                'date' => $rdvs->first()->date_heure->format('d/m/Y'),
                'rendez_vous' => $rdvs->map(function ($rdv) {
                    return [
                        'heure' => $rdv->date_heure->format('H:i'),
                        'patient' => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                        'adresse' => $rdv->patient->user->adresse,
                        'latitude' => $rdv->patient->latitude,
                        'longitude' => $rdv->patient->longitude,
                    ];
                })
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'tournee_optimisee' => $tournee,
                'nombre_jours' => $tournee->count(),
                'nombre_rendez_vous' => $rendezVous->count(),
            ]
        ]);
    }

     public function creneauxDisponibles(Request $request, ?int $proSanteId = null): JsonResponse
    {
        // Angular envoie en query param, Laravel peut aussi recevoir en path param
        $proId = $proSanteId ?? $request->integer('proId');
        $request->validate(['date' => 'required|date']);
        $date = Carbon::parse($request->date);
        $creneaux = $this->rendezVousService->getCreneauxDisponibles($proId, $date);
        return response()->json([
            'success' => true,
            'date' => $date->format('Y-m-d'),
            'creneauxDisponibles' => array_map(fn($c) => $c->format('H:i'), $creneaux),
        ]);
    }

    /** GET /rendezvous/pro/{proSanteId} — RDV d'un pro (ajout manquant) */
    public function byProSante(int $proSanteId): JsonResponse
    {
        $rdv = RendezVous::with(['patient.user'])
            ->where('pro_sante_id', $proSanteId)
            ->orderBy('date_heure', 'asc')->paginate(20);
        return response()->json(['success' => true, 'data' => $rdv]);
    }
}