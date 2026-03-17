<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Facture;
use App\Models\Patient;
use App\Models\ProSante;
use App\Enums\EtatPaiement;
use App\Http\Requests\Paiement\InitierPaiementRequest;
use App\Http\Requests\Paiement\CallbackPaytechRequest;
use App\Services\PaytechService;
use App\Services\PDFGeneratorService;
use App\Repositories\PaiementRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PaiementController extends Controller
{
    protected $paytechService;
    protected $pdfGeneratorService;
    protected $paiementRepository;

    public function __construct(
        PaytechService $paytechService,
        PDFGeneratorService $pdfGeneratorService,
        PaiementRepository $paiementRepository
    ) {
        $this->middleware('auth:sanctum');
        $this->paytechService = $paytechService;
        $this->pdfGeneratorService = $pdfGeneratorService;
        $this->paiementRepository = $paiementRepository;
    }

    /**
     * @OA\Get(
     *     path="/api/paiements",
     *     summary="Liste des paiements",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="patient_id",
     *         in="query",
     *         description="Filtrer par patient",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="statut",
     *         in="query",
     *         description="Filtrer par statut",
     *         @OA\Schema(type="string", enum={"SUCCES", "ECHEC", "EN_ATTENTE"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des paiements"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $patientId = $request->query('patient_id');
        $statut = $request->query('statut');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = Paiement::with(['patient.user', 'professionnel.user', 'facture']);

        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        if ($statut) {
            $query->where('statut', $statut);
        }

        if ($dateFrom) {
            $query->whereDate('date_paiement', '>=', Carbon::parse($dateFrom));
        }

        if ($dateTo) {
            $query->whereDate('date_paiement', '<=', Carbon::parse($dateTo));
        }

        $paiements = $query->orderBy('date_paiement', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $paiements
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/paiements/initier",
     *     summary="Initier un paiement",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/InitierPaiementRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Paiement initié"
     *     )
     * )
     */
    public function initierPaiement(InitierPaiementRequest $request): JsonResponse
    {
        // Créer d'abord la facture
        $facture = Facture::create([
            'numero' => 'FAC-' . date('Ymd') . '-' . Str::random(6),
            'date_emission' => now(),
            'montant' => $request->montant,
            'etat_paiement' => EtatPaiement::EN_ATTENTE,
        ]);

        // Créer le paiement
        $paiement = Paiement::create([
            'montant' => $request->montant,
            'date_paiement' => now(),
            'patient_id' => $request->patient_id,
            'professionnel_id' => $request->professionnel_id,
            'facture_id' => $facture->id,
            'methode' => $request->methode,
            'statut' => 'EN_ATTENTE',
            'reference' => 'PAY-' . Str::random(10),
        ]);

        // Lier la facture au paiement
        $facture->paiement_id = $paiement->id;
        $facture->save();

        // Initier le paiement via PayTech
        try {
            $redirectUrl = $this->paytechService->initierPaiement(
                $request->montant,
                $request->methode,
                $paiement->id,
                $request->patient_id
            );

            return response()->json([
                'success' => true,
                'message' => 'Paiement initié avec succès',
                'redirect_url' => $redirectUrl,
                'paiement' => $paiement,
                'facture' => $facture
            ]);
        } catch (\Exception $e) {
            // En cas d'erreur, mettre à jour le statut
            $paiement->statut = 'ECHEC';
            $paiement->save();
            
            $facture->etat_paiement = EtatPaiement::ECHEC;
            $facture->save();

            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'initialisation du paiement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/paiements/callback",
     *     summary="Callback PayTech pour les paiements",
     *     tags={"Paiements"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/CallbackPaytechRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Callback traité"
     *     )
     * )
     */
    public function callback(CallbackPaytechRequest $request): JsonResponse
    {
        $refCommand = $request->ref_command;
        $transactionId = $request->transactionId;
        $status = $request->status;
        $amount = $request->amount;

        // Trouver le paiement par transactionId
        $paiement = Paiement::find($transactionId);
        
        if (!$paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non trouvé'
            ], 404);
        }

        // Mettre à jour le statut du paiement
        $paiement->statut = ($status === 'success') ? 'SUCCES' : 'ECHEC';
        $paiement->save();

        // Mettre à jour la facture
        if ($paiement->facture) {
            $paiement->facture->etat_paiement = ($status === 'success') 
                ? EtatPaiement::PAYEE 
                : EtatPaiement::ECHEC;
            $paiement->facture->save();
        }

        // Émettre un événement
        if ($status === 'success') {
            event(new \App\Events\PaiementReussi($paiement));
        }

        return response()->json([
            'success' => true,
            'message' => 'Callback traité avec succès',
            'paiement_id' => $paiement->id,
            'statut' => $paiement->statut
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/paiements/{id}",
     *     summary="Afficher un paiement",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails du paiement"
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $paiement = Paiement::with(['patient.user', 'professionnel.user', 'facture'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $paiement
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/paiements/patient/{patientId}",
     *     summary="Paiements d'un patient",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="patientId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des paiements du patient"
     *     )
     * )
     */
    public function byPatient($patientId): JsonResponse
    {
        $paiements = Paiement::with(['professionnel.user', 'facture'])
            ->where('patient_id', $patientId)
            ->orderBy('date_paiement', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $paiements
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/paiements/facture/{factureId}/generate-pdf",
     *     summary="Générer le PDF d'une facture",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="factureId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="URL du PDF généré"
     *     )
     * )
     */
    public function generateFacturePDF($factureId): JsonResponse
    {
        $facture = Facture::with(['paiement.patient.user', 'paiement.professionnel.user'])->findOrFail($factureId);
        
        if (!$facture->paiement) {
            return response()->json([
                'success' => false,
                'message' => 'Aucun paiement associé à cette facture'
            ], 404);
        }

        $pdfUrl = $this->pdfGeneratorService->genererFacturePDF($facture->paiement, $facture->numero);

        return response()->json([
            'success' => true,
            'message' => 'Facture générée avec succès',
            'pdf_url' => $pdfUrl
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/paiements/statistiques",
     *     summary="Statistiques des paiements",
     *     tags={"Paiements"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="periode",
     *         in="query",
     *         description="Période (today, week, month, year)",
     *         @OA\Schema(type="string", enum={"today", "week", "month", "year"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statistiques"
     *     )
     * )
     */
    public function statistiques(Request $request): JsonResponse
    {
        $periode = $request->query('periode', 'month');
        $now = Carbon::now();

        switch ($periode) {
            case 'today':
                $startDate = $now->startOfDay();
                $endDate = $now->endOfDay();
                break;
            case 'week':
                $startDate = $now->startOfWeek();
                $endDate = $now->endOfWeek();
                break;
            case 'month':
                $startDate = $now->startOfMonth();
                $endDate = $now->endOfMonth();
                break;
            case 'year':
                $startDate = $now->startOfYear();
                $endDate = $now->endOfYear();
                break;
            default:
                $startDate = $now->startOfMonth();
                $endDate = $now->endOfMonth();
        }

        // Total des paiements réussis
        $totalReussi = Paiement::where('statut', 'SUCCES')
            ->whereBetween('date_paiement', [$startDate, $endDate])
            ->sum('montant');

        // Nombre de paiements par statut
        $parStatut = Paiement::whereBetween('date_paiement', [$startDate, $endDate])
            ->selectRaw('statut, COUNT(*) as count, SUM(montant) as total')
            ->groupBy('statut')
            ->get();

        // Paiements par méthode
        $parMethode = Paiement::whereBetween('date_paiement', [$startDate, $endDate])
            ->selectRaw('methode, COUNT(*) as count, SUM(montant) as total')
            ->groupBy('methode')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'periode' => $periode,
                'date_debut' => $startDate->toDateString(),
                'date_fin' => $endDate->toDateString(),
                'total_reussi' => $totalReussi,
                'par_statut' => $parStatut,
                'par_methode' => $parMethode,
                'nombre_total' => Paiement::whereBetween('date_paiement', [$startDate, $endDate])->count(),
            ]
        ]);
    }

    public function initierPourFacture(Request $request, int $factureId): JsonResponse
    {
        // On récupère la facture existante et on initie le paiement dessus
        $facture = Facture::findOrFail($factureId);
        $request->merge(['montant' => $facture->montant]); // Utiliser le montant de la facture
        return $this->initierPaiement($request);
    }

    /** GET /paiements/montant/{patientId} — Montant total restant à payer */
    public function montantAPayer(int $patientId): JsonResponse
    {
        $montant = Facture::whereHas('paiement', 
            fn($q) => $q->where('patient_id', $patientId))
            ->where('etat_paiement', 'EN_ATTENTE')->sum('montant');
        return response()->json($montant); // Retourne un nombre brut comme attendu par Angular
    }

    /** GET /paiements/factures/{patientId} — Liste des factures d'un patient */
    public function facturesPatient(int $patientId): JsonResponse
    {
        $factures = Facture::whereHas('paiement', 
            fn($q) => $q->where('patient_id', $patientId))
            ->with('paiement.professionnel.user')->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $factures]);
    }

    /** DELETE /paiements/factures/{id} — Supprimer une facture */
    public function deleteFacture(int $id): JsonResponse
    {
        $facture = Facture::findOrFail($id);
        $facture->delete();
        return response()->json(['success' => true, 'message' => 'Facture supprimée']);
    }
}