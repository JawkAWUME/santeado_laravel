<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ProSante;
use App\Enums\RoleUser;
use App\Repositories\ProSanteRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ProSanteController extends Controller
{
    protected $proSanteRepository;

    public function __construct(ProSanteRepository $proSanteRepository)
    {
        $this->middleware('auth:sanctum');
        $this->proSanteRepository = $proSanteRepository;
    }

    /**
     * @OA\Get(
     *     path="/api/pro-santes",
     *     summary="Liste des professionnels de santé",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Recherche par nom, prénom ou spécialité",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="specialite",
     *         in="query",
     *         description="Filtrer par spécialité",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="tarif_max",
     *         in="query",
     *         description="Filtrer par tarif maximum",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="latitude",
     *         in="query",
     *         description="Latitude pour la recherche de proximité",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="longitude",
     *         in="query",
     *         description="Longitude pour la recherche de proximité",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Parameter(
     *         name="rayon_km",
     *         in="query",
     *         description="Rayon de recherche en km",
     *         @OA\Schema(type="number", format="float")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Liste des professionnels"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');
        $specialite = $request->query('specialite');
        $tarifMax = $request->query('tarif_max');
        $latitude = $request->query('latitude');
        $longitude = $request->query('longitude');
        $rayonKm = $request->query('rayon_km');

        if ($search) {
            $proSantes = $this->proSanteRepository->findByNomPrenomOrSpecialite($search, $specialite);
        } elseif ($specialite) {
            $proSantes = $this->proSanteRepository->findBySpecialite($specialite);
        } elseif ($tarifMax) {
            $proSantes = $this->proSanteRepository->findByTarifLessThanEqual($tarifMax);
        } else {
            $proSantes = ProSante::with('user')->paginate(15);
        }

        // Calculer les distances si coordonnées fournies
        if ($latitude && $longitude && $proSantes) {
            $proSantes = $proSantes->map(function ($pro) use ($latitude, $longitude, $rayonKm) {
                $pro->distance_km = $this->calculerDistance(
                    $latitude, $longitude,
                    $pro->latitude, $pro->longitude
                );
                return $pro;
            });

            // Filtrer par rayon si spécifié
            if ($rayonKm) {
                $proSantes = $proSantes->filter(function ($pro) use ($rayonKm) {
                    return $pro->distance_km <= $rayonKm;
                });
            }

            // Trier par distance
            $proSantes = $proSantes->sortBy('distance_km');
        }

        return response()->json([
            'success' => true,
            'data' => $proSantes
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/pro-santes",
     *     summary="Créer un nouveau professionnel de santé",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom", "prenom", "sexe", "email", "password", "specialite"},
     *             @OA\Property(property="nom", type="string", example="Diop"),
     *             @OA\Property(property="prenom", type="string", example="Mamadou"),
     *             @OA\Property(property="sexe", type="string", example="M"),
     *             @OA\Property(property="email", type="string", format="email", example="mamadou.diop@email.com"),
     *             @OA\Property(property="password", type="string", format="password", example="password123"),
     *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     *             @OA\Property(property="adresse", type="string", example="Rue 456, Dakar"),
     *             @OA\Property(property="numero_telephone", type="string", example="781234567"),
     *             @OA\Property(property="specialite", type="string", example="Généraliste"),
     *             @OA\Property(property="description", type="string", example="Médecin généraliste avec 10 ans d'expérience"),
     *             @OA\Property(property="tarif", type="number", format="float", example=15000.00),
     *             @OA\Property(property="latitude", type="number", format="float", example=14.7167),
     *             @OA\Property(property="longitude", type="number", format="float", example=-17.4677)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Professionnel créé avec succès"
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
            
            // Champs spécifiques pro santé
            'specialite' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tarif' => 'nullable|numeric|min:0',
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
            'role' => RoleUser::PRO_SANTE,
            'enabled' => true,
        ]);

        // Créer le professionnel de santé
        $proSante = ProSante::create([
            'user_id' => $user->id,
            'specialite' => $validated['specialite'],
            'description' => $validated['description'] ?? null,
            'tarif' => $validated['tarif'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Professionnel de santé créé avec succès',
            'data' => $proSante->load('user')
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/pro-santes/{id}",
     *     summary="Afficher un professionnel de santé",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Détails du professionnel"
     *     )
     * )
     */
    public function show($id): JsonResponse
    {
        $proSante = ProSante::with([
            'user', 
            'dossierMedicaux.patient.user',
            'rendezVous.patient.user',
            'evaluations.patient.user'
        ])->findOrFail($id);

        // Ajouter les statistiques
        $statistiques = [
            'nombre_dossiers' => $proSante->dossierMedicaux()->count(),
            'nombre_rendez_vous' => $proSante->rendezVous()->count(),
            'nombre_evaluations' => $proSante->evaluations()->count(),
            'note_moyenne' => $proSante->evaluations()->avg('note') ?? 0,
        ];

        $proSante->statistiques = $statistiques;

        return response()->json([
            'success' => true,
            'data' => $proSante
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/pro-santes/{id}",
     *     summary="Mettre à jour un professionnel de santé",
     *     tags={"Professionnels de Santé"},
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
     *             @OA\Property(property="specialite", type="string"),
     *             @OA\Property(property="description", type="string"),
     *             @OA\Property(property="tarif", type="number"),
     *             @OA\Property(property="latitude", type="number"),
     *             @OA\Property(property="longitude", type="number")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Professionnel mis à jour"
     *     )
     * )
     */
    public function update(Request $request, $id): JsonResponse
    {
        $proSante = ProSante::with('user')->findOrFail($id);
        $user = $proSante->user;

        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'sexe' => 'sometimes|string|in:M,F',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'adresse' => 'nullable|string|max:500',
            'numero_telephone' => 'sometimes|string|max:20',
            
            // Champs spécifiques pro santé
            'specialite' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'tarif' => 'nullable|numeric|min:0',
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

        // Mettre à jour le professionnel
        if (isset($validated['specialite'])) $proSante->specialite = $validated['specialite'];
        if (isset($validated['description'])) $proSante->description = $validated['description'];
        if (isset($validated['tarif'])) $proSante->tarif = $validated['tarif'];
        if (isset($validated['latitude'])) $proSante->latitude = $validated['latitude'];
        if (isset($validated['longitude'])) $proSante->longitude = $validated['longitude'];
        
        if ($proSante->isDirty()) {
            $proSante->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Professionnel de santé mis à jour avec succès',
            'data' => $proSante->load('user')
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/pro-santes/{id}",
     *     summary="Supprimer un professionnel de santé",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Professionnel supprimé"
     *     )
     * )
     */
    public function destroy($id): JsonResponse
    {
        $proSante = ProSante::findOrFail($id);
        $user = $proSante->user;
        
        $proSante->delete();
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Professionnel de santé supprimé avec succès'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/pro-santes/{id}/creneaux-disponibles",
     *     summary="Obtenir les créneaux disponibles d'un professionnel",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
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
    public function creneauxDisponibles(Request $request, $id): JsonResponse
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = \Carbon\Carbon::parse($request->date);
        
        // Heures de travail par défaut (9h-17h)
        $heureDebut = 9;
        $heureFin = 17;
        $dureeCreneau = 30; // minutes

        $creneaux = [];
        $heureCourante = $date->copy()->setHour($heureDebut)->setMinute(0);

        while ($heureCourante->hour < $heureFin) {
            // Vérifier si le créneau est pris
            $creneauPris = \App\Models\RendezVous::where('pro_sante_id', $id)
                ->where('date_heure', $heureCourante)
                ->exists();

            if (!$creneauPris) {
                $creneaux[] = $heureCourante->format('H:i');
            }

            $heureCourante->addMinutes($dureeCreneau);
        }

        return response()->json([
            'success' => true,
            'date' => $date->format('Y-m-d'),
            'creneaux_disponibles' => $creneaux,
            'heure_debut' => $heureDebut . ':00',
            'heure_fin' => $heureFin . ':00',
            'duree_creneau' => $dureeCreneau . ' minutes',
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/pro-santes/{id}/statistiques",
     *     summary="Statistiques d'un professionnel de santé",
     *     tags={"Professionnels de Santé"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="periode",
     *         in="query",
     *         description="Période (week, month, year)",
     *         @OA\Schema(type="string", enum={"week", "month", "year"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Statistiques du professionnel"
     *     )
     * )
     */
    public function statistiques(Request $request, $id): JsonResponse
    {
        $proSante = ProSante::findOrFail($id);
        $periode = $request->query('periode', 'month');
        
        $maintenant = \Carbon\Carbon::now();
        
        switch ($periode) {
            case 'week':
                $dateDebut = $maintenant->startOfWeek();
                break;
            case 'year':
                $dateDebut = $maintenant->startOfYear();
                break;
            default:
                $dateDebut = $maintenant->startOfMonth();
        }

        $statistiques = [
            'periode' => $periode,
            'rendez_vous_total' => $proSante->rendezVous()
                ->where('date_heure', '>=', $dateDebut)
                ->count(),
            'rendez_vous_annules' => $proSante->rendezVous()
                ->where('date_heure', '>=', $dateDebut)
                ->where('statut', 'ANNULÉ')
                ->count(),
            'dossiers_nouveaux' => $proSante->dossierMedicaux()
                ->where('date', '>=', $dateDebut)
                ->count(),
            'revenus_total' => $proSante->paiements()
                ->where('date_paiement', '>=', $dateDebut)
                ->where('statut', 'SUCCES')
                ->sum('montant'),
            'note_moyenne' => $proSante->evaluations()->avg('note') ?? 0,
            'nombre_evaluations' => $proSante->evaluations()->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'pro_sante' => $proSante->load('user'),
                'statistiques' => $statistiques
            ]
        ]);
    }

    /**
     * Calculer la distance entre deux points (formule haversine)
     */
    private function calculerDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $R = 6371; // Rayon de la Terre en km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $R * $c;
    }

    public function recherche(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'specialite' => 'nullable|string',
            'tarifMax' => 'nullable|numeric|min:0',
            'rayonKm' => 'nullable|numeric|min:1|max:500',
        ]);

        $lat = $request->latitude;
        $lon = $request->longitude;
        $rayon = $request->rayonKm ?? 50; // Rayon par défaut 50km

        $query = ProSante::with('user');
        if ($request->filled('specialite')) $query->where('specialite', $request->specialite);
        if ($request->filled('tarifMax')) $query->where('tarif', '<=', $request->tarifMax);

        $pros = $query->get()->map(function($pro) use ($lat, $lon) {
            $pro->distanceKm = $this->calculerDistance($lat, $lon, $pro->latitude, $pro->longitude); // camelCase pour Angular
            return $pro;
        })->filter(fn($pro) => $pro->distanceKm <= $rayon)->sortBy('distanceKm')->values();

        return response()->json(['success' => true, 'data' => $pros]);
    }
}