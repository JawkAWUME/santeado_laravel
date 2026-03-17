<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Enums\RoleUser;
use App\Repositories\PatientRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    protected $patientRepository;

    public function __construct(PatientRepository $patientRepository)
    {
        $this->middleware('auth:sanctum');
        $this->patientRepository = $patientRepository;
    }

    /**
     * @OA\Get(
     *     path="/api/patients",
     *     summary="Liste des patients",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Recherche par nom, prénom ou email",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="situation_familiale",
     *         in="query",
     *         description="Filtrer par situation familiale",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="lieu_naissance",
     *         in="query",
     *         description="Filtrer par lieu de naissance",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des patients"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $situationFamiliale = $request->query('situation_familiale');
        $lieuNaissance = $request->query('lieu_naissance');

        $query = Patient::with('user');

        if ($search) {
            $patients = $this->patientRepository->findBySearchTerm($search);
        } elseif ($situationFamiliale) {
            $query->where('situation_familiale', $situationFamiliale);
            $patients = $query->paginate(15);
        } elseif ($lieuNaissance) {
            $query->where('lieu_naissance', $lieuNaissance);
            $patients = $query->paginate(15);
        } else {
            $patients = $query->paginate(15);
        }

        return response()->json([
            'success' => true,
            'data' => $patients
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/patients",
     *     summary="Créer un nouveau patient",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom", "prenom", "sexe", "email", "password", "matricule", "date_naissance"},
     *             @OA\Property(property="nom", type="string", example="Diallo"),
     *             @OA\Property(property="prenom", type="string", example="Ibrahima"),
     *             @OA\Property(property="sexe", type="string", example="M"),
     *             @OA\Property(property="email", type="string", format="email", example="ibrahima.diallo@email.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     *             @OA\Property(property="adresse", type="string", example="Rue 123, Dakar"),
     *             @OA\Property(property="numero_telephone", type="string", example="771234567"),
     *             @OA\Property(property="matricule", type="string", example="PAT-2024001"),
     *             @OA\Property(property="date_naissance", type="string", format="date", example="1990-01-01"),
     *             @OA\Property(property="lieu_naissance", type="string", example="Dakar"),
     *             @OA\Property(property="situation_familiale", type="string", example="Célibataire"),
     *             @OA\Property(property="latitude", type="number", format="float", example=14.7167),
     *             @OA\Property(property="longitude", type="number", format="float", example=-17.4677)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Patient créé avec succès"
     *     )
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'sexe' => 'required|string|in:M,F',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
            'adresse' => 'nullable|string|max:500',
            'numero_telephone' => 'required|string|max:20',
            
            // Champs spécifiques patient
            'matricule' => 'required|string|unique:patients,matricule',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string',
            'situation_familiale' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'sexe' => $validated['sexe'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'adresse' => $validated['adresse'] ?? null,
            'numero_telephone' => $validated['numero_telephone'],
            'role' => RoleUser::PATIENT,
            'enabled' => true,
        ]);

        // Créer le patient
        $patient = Patient::create([
            'user_id' => $user->id,
            'matricule' => $validated['matricule'],
            'date_naissance' => $validated['date_naissance'],
            'lieu_naissance' => $validated['lieu_naissance'] ?? null,
            'situation_familiale' => $validated['situation_familiale'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Patient créé avec succès',
            'data' => $patient->load('user')
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/patients/{id}",
     *     summary="Afficher un patient",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails du patient"
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $patient = Patient::with([
            'user', 
            'dossierMedicaux.proSante.user',
            'rendezVous.proSante.user',
            'paiements.professionnel.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $patient
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/patients/{id}",
     *     summary="Mettre à jour un patient",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="nom", type="string"),
     *             @OA\Property(property="prenom", type="string"),
     *             @OA\Property(property="sexe", type="string"),
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="adresse", type="string"),
     *             @OA\Property(property="numero_telephone", type="string"),
     *             @OA\Property(property="lieu_naissance", type="string"),
     *             @OA\Property(property="situation_familiale", type="string"),
     *             @OA\Property(property="latitude", type="number"),
     *             @OA\Property(property="longitude", type="number")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Patient mis à jour"
     *     )
     * )
     */
    public function update(Request $request, $id): JsonResponse
    {
        $patient = Patient::with('user')->findOrFail($id);
        $user = $patient->user;

        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'sexe' => 'sometimes|string|in:M,F',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'adresse' => 'nullable|string|max:500',
            'numero_telephone' => 'sometimes|string|max:20',
            
            // Champs spécifiques patient
            'matricule' => 'sometimes|string|unique:patients,matricule,' . $patient->id,
            'date_naissance' => 'sometimes|date',
            'lieu_naissance' => 'nullable|string',
            'situation_familiale' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // Mettre à jour l'utilisateur
        if (isset($validated['nom'])) $user->nom = $validated['nom'];
        if (isset($validated['prenom'])) $user->prenom = $validated['prenom'];
        if (isset($validated['sexe'])) $user->sexe = $validated['sexe'];
        if (isset($validated['email'])) $user->email = $validated['email'];
        if (isset($validated['adresse'])) $user->adresse = $validated['adresse'];
        if (isset($validated['numero_telephone'])) $user->numero_telephone = $validated['numero_telephone'];
        
        if ($user->isDirty()) {
            $user->save();
        }

        // Mettre à jour le patient
        if (isset($validated['matricule'])) $patient->matricule = $validated['matricule'];
        if (isset($validated['date_naissance'])) $patient->date_naissance = $validated['date_naissance'];
        if (isset($validated['lieu_naissance'])) $patient->lieu_naissance = $validated['lieu_naissance'];
        if (isset($validated['situation_familiale'])) $patient->situation_familiale = $validated['situation_familiale'];
        if (isset($validated['latitude'])) $patient->latitude = $validated['latitude'];
        if (isset($validated['longitude'])) $patient->longitude = $validated['longitude'];
        
        if ($patient->isDirty()) {
            $patient->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Patient mis à jour avec succès',
            'data' => $patient->load('user')
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/patients/{id}",
     *     summary="Supprimer un patient",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Patient supprimé"
     *     )
     * )
     */
    public function destroy($id): JsonResponse
    {
        $patient = Patient::findOrFail($id);
        $user = $patient->user;
        
        $patient->delete();
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Patient supprimé avec succès'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/patients/search/matricule/{matricule}",
     *     summary="Rechercher un patient par matricule",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="matricule",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Patient trouvé"
     *     )
     * )
     */
    public function searchByMatricule($matricule): JsonResponse
    {
        $patient = $this->patientRepository->findByMatricule($matricule);
        
        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $patient->load('user')
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/patients/{id}/statistiques",
     *     summary="Statistiques d'un patient",
     *     tags={"Patients"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statistiques du patient"
     *     )
     * )
     */
    public function statistiques($id): JsonResponse
    {
        $patient = Patient::withCount([
            'dossierMedicaux',
            'rendezVous',
            'paiements'
        ])->findOrFail($id);

        $dernierPaiement = $patient->paiements()->latest('date_paiement')->first();
        $montantTotal = $patient->paiements()->sum('montant');

        return response()->json([
            'success' => true,
            'data' => [
                'patient' => $patient->load('user'),
                'statistiques' => [
                    'nombre_dossiers' => $patient->dossier_medicaux_count,
                    'nombre_rendez_vous' => $patient->rendez_vous_count,
                    'nombre_paiements' => $patient->paiements_count,
                    'montant_total_paye' => $montantTotal,
                    'dernier_paiement' => $dernierPaiement,
                ]
            ]
        ]);
    }
}