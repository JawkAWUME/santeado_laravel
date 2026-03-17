<?php

namespace App\Http\Controllers;

use App\Models\Teleconsultation;
use App\Models\Message;
use App\Http\Requests\Teleconsultation\PlanifierTeleconsultationRequest;
use App\Http\Requests\Teleconsultation\EnvoyerMessageRequest;
use App\Services\TeleconsultationService;
use App\Repositories\TeleconsultationRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class TeleconsultationController extends Controller
{
    protected $teleconsultationService;
    protected $teleconsultationRepository;

    public function __construct(
        TeleconsultationService $teleconsultationService,
        TeleconsultationRepository $teleconsultationRepository
    ) {
        $this->middleware('auth:sanctum');
        $this->teleconsultationService = $teleconsultationService;
        $this->teleconsultationRepository = $teleconsultationRepository;
    }

    /**
     * @OA\Get(
     *     path="/api/teleconsultations",
     *     summary="Liste des téléconsultations",
     *     tags={"Téléconsultations"},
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
     *         @OA\Schema(type="string", enum={"EN_ATTENTE", "EN_COURS", "TERMINEE", "ANNULEE"})
     *     ),
     *     @OA\Parameter(
     *         name="futures",
     *         in="query",
     *         description="Seulement les téléconsultations futures",
     *         @OA\Schema(type="boolean")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des téléconsultations"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $patientId = $request->query('patient_id');
        $proSanteId = $request->query('pro_sante_id');
        $statut = $request->query('statut');
        $futures = $request->query('futures', false);

        $query = Teleconsultation::with(['patient.user', 'proSante.user']);

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        if ($proSanteId) {
            $query->where('pro_sante_id', $proSanteId);
        }

        if ($statut) {
            $query->where('statut', $statut);
        }

        if ($futures) {
            $query->where('date_heure', '>=', now());
        }

        $teleconsultations = $query->orderBy('date_heure', 'asc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $teleconsultations
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/teleconsultations",
     *     summary="Planifier une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/PlanifierTeleconsultationRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Téléconsultation planifiée"
     *     )
     * )
     */
    public function store(PlanifierTeleconsultationRequest $request): JsonResponse
    {
        try {
            $dateHeure = Carbon::parse($request->date_heure);
            $teleconsultation = $this->teleconsultationService->planifierTeleconsultation(
                $request->patient_id,
                $request->pro_sante_id,
                $dateHeure
            );

            // Émettre l'événement
            event(new \App\Events\TeleconsultationPlanifiee($teleconsultation));

            return response()->json([
                'success' => true,
                'message' => 'Téléconsultation planifiée avec succès',
                'data' => $teleconsultation->load(['patient.user', 'proSante.user'])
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
     *     path="/api/teleconsultations/{id}",
     *     summary="Afficher une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails de la téléconsultation"
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $teleconsultation = Teleconsultation::with([
            'patient.user', 
            'proSante.user',
            'messages.expediteur.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $teleconsultation
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/teleconsultations/{id}",
     *     summary="Mettre à jour une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="statut", type="string", enum={"EN_ATTENTE", "EN_COURS", "TERMINEE", "ANNULEE"}),
     *             @OA\Property(property="notes", type="string"),
     *             @OA\Property(property="date_heure", type="string", format="date-time")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Téléconsultation mise à jour"
     *     )
     * )
     */
    public function update(Request $request, $id): JsonResponse
    {
        $teleconsultation = Teleconsultation::findOrFail($id);
        
        $validated = $request->validate([
            'statut' => 'sometimes|string|in:EN_ATTENTE,EN_COURS,TERMINEE,ANNULEE',
            'notes' => 'nullable|string',
            'date_heure' => 'sometimes|date|after:now',
        ]);

        $teleconsultation->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Téléconsultation mise à jour avec succès',
            'data' => $teleconsultation->load(['patient.user', 'proSante.user'])
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/teleconsultations/{id}",
     *     summary="Supprimer une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Téléconsultation supprimée"
     *     )
     * )
     */
    public function destroy($id): JsonResponse
    {
        $teleconsultation = Teleconsultation::findOrFail($id);
        $teleconsultation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Téléconsultation supprimée avec succès'
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/teleconsultations/{id}/annuler",
     *     summary="Annuler une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Téléconsultation annulée"
     *     )
     * )
     */
    public function annuler($id): JsonResponse
    {
        $user = auth()->user();
        
        if ($user->role === 'PATIENT') {
            $patientId = $user->patient->id;
        } elseif ($user->role === 'PRO_SANTE') {
            $proSanteId = $user->proSante->id;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Vous devez être patient ou professionnel de santé pour annuler une téléconsultation'
            ], 403);
        }

        $demandeurId = $patientId ?? $proSanteId;
        $this->teleconsultationService->annulerTeleconsultation($id, $demandeurId);

        return response()->json([
            'success' => true,
            'message' => 'Téléconsultation annulée avec succès'
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/teleconsultations/{id}/messages",
     *     summary="Envoyer un message dans une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/EnvoyerMessageRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Message envoyé"
     *     )
     * )
     */
    public function envoyerMessage(EnvoyerMessageRequest $request, $id): JsonResponse
    {
        $user = auth()->user();
        
        // Déterminer l'ID de l'expéditeur selon le rôle
        if ($user->role === 'PATIENT') {
            $expediteurId = $user->patient->id;
        } elseif ($user->role === 'PRO_SANTE') {
            $expediteurId = $user->proSante->id;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les patients et professionnels de santé peuvent envoyer des messages'
            ], 403);
        }

        try {
            $message = $this->teleconsultationService->envoyerMessage(
                $id,
                $expediteurId,
                $request->contenu
            );

            return response()->json([
                'success' => true,
                'message' => 'Message envoyé avec succès',
                'data' => $message->load('expediteur.user')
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
     *     path="/api/teleconsultations/{id}/messages",
     *     summary="Récupérer les messages d'une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des messages"
     *     )
     * )
     */
    public function getMessages($id): JsonResponse
    {
        $messages = $this->teleconsultationService->getMessages($id);

        return response()->json([
            'success' => true,
            'data' => $messages->load('expediteur.user')
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/teleconsultations/{id}/commencer",
     *     summary="Commencer une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Téléconsultation commencée"
     *     )
     * )
     */
    public function commencer($id): JsonResponse
    {
        $teleconsultation = Teleconsultation::findOrFail($id);
        
        // Vérifier que l'utilisateur est le professionnel de santé
        $user = auth()->user();
        if ($user->role !== 'PRO_SANTE' || $user->proSante->id !== $teleconsultation->pro_sante_id) {
            return response()->json([
                'success' => false,
                'message' => 'Seul le professionnel de santé peut commencer la téléconsultation'
            ], 403);
        }

        $teleconsultation->statut = 'EN_COURS';
        $teleconsultation->save();

        return response()->json([
            'success' => true,
            'message' => 'Téléconsultation commencée',
            'data' => $teleconsultation
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/teleconsultations/{id}/terminer",
     *     summary="Terminer une téléconsultation",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="notes", type="string", description="Notes de la consultation")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Téléconsultation terminée"
     *     )
     * )
     */
    public function terminer(Request $request, $id): JsonResponse
    {
        $teleconsultation = Teleconsultation::findOrFail($id);
        
        // Vérifier que l'utilisateur est le professionnel de santé
        $user = auth()->user();
        if ($user->role !== 'PRO_SANTE' || $user->proSante->id !== $teleconsultation->pro_sante_id) {
            return response()->json([
                'success' => false,
                'message' => 'Seul le professionnel de santé peut terminer la téléconsultation'
            ], 403);
        }

        $teleconsultation->statut = 'TERMINEE';
        $teleconsultation->notes = $request->notes;
        $teleconsultation->save();

        return response()->json([
            'success' => true,
            'message' => 'Téléconsultation terminée',
            'data' => $teleconsultation
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/teleconsultations/patient/{patientId}",
     *     summary="Téléconsultations d'un patient",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="patientId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des téléconsultations du patient"
     *     )
     * )
     */
    public function byPatient($patientId): JsonResponse
    {
        $teleconsultations = Teleconsultation::with('proSante.user')
            ->where('patient_id', $patientId)
            ->orderBy('date_heure', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $teleconsultations
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/teleconsultations/pro/{proSanteId}",
     *     summary="Téléconsultations d'un professionnel de santé",
     *     tags={"Téléconsultations"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="proSanteId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des téléconsultations du professionnel"
     *     )
     * )
     */
    public function byProSante($proSanteId): JsonResponse
    {
        $teleconsultations = Teleconsultation::with('patient.user')
            ->where('pro_sante_id', $proSanteId)
            ->orderBy('date_heure', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $teleconsultations
        ]);
    }

    public function planifier(Request $request): JsonResponse
    {
        $request->merge([
            'patient_id' => $request->patientId,
            'pro_sante_id' => $request->medecinId,
            'date_heure' => $request->dateHeure,
        ]);

        return $this->store(new PlanifierTeleconsultationRequest($request->all())); // Réutiliser store()
    }

}