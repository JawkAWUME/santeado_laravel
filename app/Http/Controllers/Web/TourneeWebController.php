<?php

// ════════════════════════════════════════════════════════════════════════════
//  app/Http/Controllers/Web/TourneeWebController.php
//
//  CORRECTIONS appliquées :
//    1. middleware('role:pro_sante') → middleware('role:PRO_SANTE')
//       CheckRole compare la valeur brute de l'enum en MAJUSCULES
//    2. downloadExport($format) → downloadExport(Request $request)
//       La route ne passe pas de segment {format} ; le format vient de la query string
// ════════════════════════════════════════════════════════════════════════════

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\RendezVous;
use App\Models\ProSante;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class TourneeWebController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // ✔ CORRECTION : 'pro_sante' → 'PRO_SANTE'  (CheckRole compare en string exacte)
        $this->middleware('role:PRO_SANTE');
    }

    /**
     * Afficher la page de tournée optimisée.
     * Route : GET /tournee-optimisee  →  tournee
     */
    public function index()
    {
        $user     = Auth::user();
        $proSante = ProSante::where('user_id', $user->id)->first();

        if (!$proSante) {
            return redirect()->route('home')
                ->with('error', "Vous devez d'abord compléter votre profil professionnel.");
        }

        $rendezVous = RendezVous::with(['patient.user', 'patient'])
            ->where('pro_sante_id', $proSante->id)
            ->where('date_heure', '>=', now())
            ->where('statut', '!=', 'ANNULÉ')
            ->orderBy('date_heure', 'asc')
            ->get();

        $metrics   = $this->calculateMetrics($rendezVous, $proSante);
        $events    = $this->transformerRendezVousEnEvents($rendezVous);
        $locations = $this->getLocationsForMap($rendezVous);

        return view('pro.tournee-optimisee', [
            'user'          => $user,
            'proSante'      => $proSante,
            'rendezVous'    => $rendezVous,
            'events'        => json_encode($events),
            'locations'     => json_encode($locations),
            'metrics'       => $metrics,
            'mapbox_token'  => config('services.mapbox.access_token'),
        ]);
    }

    /**
     * Récupérer les rendez-vous pour AJAX (FullCalendar / Mapbox).
     */
    public function getRendezVous(Request $request): JsonResponse
    {
        $user     = Auth::user();
        $proSante = ProSante::where('user_id', $user->id)->first();

        if (!$proSante) {
            return response()->json(['success' => false, 'message' => 'Profil professionnel non trouvé'], 404);
        }

        $query = RendezVous::with(['patient.user', 'patient'])
            ->where('pro_sante_id', $proSante->id)
            ->where('statut', '!=', 'ANNULÉ');

        if ($request->filled(['start', 'end'])) {
            $query->whereBetween('date_heure', [Carbon::parse($request->start), Carbon::parse($request->end)]);
        }
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $rendezVous     = $query->orderBy('date_heure', 'asc')->get();
        $events         = $this->transformerRendezVousEnEvents($rendezVous);
        $locations      = $this->getLocationsForMap($rendezVous);
        $metrics        = $this->calculateMetrics($rendezVous, $proSante);
        $optimizedRoute = $this->calculateOptimizedRoute($locations);

        return response()->json([
            'success'         => true,
            'events'          => $events,
            'locations'       => $locations,
            'metrics'         => $metrics,
            'optimized_route' => $optimizedRoute,
            'total'           => $rendezVous->count(),
        ]);
    }

    /**
     * Optimiser manuellement la tournée.
     */
    public function optimizeRoute(Request $request): JsonResponse
    {
        $request->validate([
            'locations'         => 'required|array',
            'optimization_type' => 'nullable|in:distance,time,both',
        ]);

        $locations = $request->locations;

        if (count($locations) < 2) {
            return response()->json(['success' => false, 'message' => 'Pas assez de locations pour optimiser.'], 422);
        }

        $optimizedLocations = $this->nearestNeighborOptimization($locations);
        $optimizedRoute     = $this->calculateOptimizedRoute($optimizedLocations);

        return response()->json([
            'success'              => true,
            'message'              => 'Itinéraire optimisé avec succès',
            'optimized_locations'  => $optimizedLocations,
            'optimized_route'      => $optimizedRoute,
            'improvement'          => $this->calculateImprovement($locations, $optimizedLocations),
        ]);
    }

    /**
     * Exporter la tournée (renvoie les données pour génération client).
     */
    public function export(Request $request): JsonResponse
    {
        $user     = Auth::user();
        $proSante = ProSante::where('user_id', $user->id)->first();

        if (!$proSante) {
            return response()->json(['success' => false, 'message' => 'Profil professionnel non trouvé'], 404);
        }

        $format     = $request->get('format', 'pdf');
        $rendezVous = RendezVous::with(['patient.user', 'patient'])
            ->where('pro_sante_id', $proSante->id)
            ->where('date_heure', '>=', now())
            ->where('statut', '!=', 'ANNULÉ')
            ->orderBy('date_heure', 'asc')
            ->get();

        $exportData = [
            'pro_sante' => [
                'nom'       => $user->nom . ' ' . $user->prenom,
                'specialite'=> $proSante->specialite,
                'telephone' => $user->numero_telephone,
                'email'     => $user->email,
            ],
            'rendez_vous' => $rendezVous->map(fn($rdv) => [
                'date'      => Carbon::parse($rdv->date_heure)->format('d/m/Y H:i'),
                'patient'   => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                'adresse'   => $rdv->patient->user->adresse,
                'telephone' => $rdv->patient->user->numero_telephone,
                'motif'     => $rdv->motif,
                'statut'    => $rdv->statut,
            ]),
            'generated_at' => now()->format('d/m/Y H:i'),
            'total'        => $rendezVous->count(),
        ];

        return response()->json([
            'success'      => true,
            'message'      => 'Export généré avec succès',
            'format'       => $format,
            'data'         => $exportData,
            'download_url' => route('tournee-optimisee.download', ['format' => $format]),
        ]);
    }

    /**
     * Télécharger l'export.
     * Route : GET /tournee/download  →  tournee-optimisee.download
     *
     * ✔ CORRECTION : la route ne passe pas de segment {format} —
     *   le format est lu depuis la query string (?format=pdf).
     *   Ancienne signature incorrecte : downloadExport($format)
     */
    public function downloadExport(Request $request)
    {
        $user     = Auth::user();
        $format   = $request->get('format', 'pdf');
        $filename = "tournee_{$user->nom}_{$user->prenom}_" . now()->format('Y-m-d') . ".{$format}";

        // TODO : générer le fichier réel via DomPDF / Laravel Excel selon $format
        return response()->json([
            'success'  => true,
            'message'  => 'Fonction de téléchargement à implémenter',
            'filename' => $filename,
        ]);
    }

    /**
     * Directions détaillées via Mapbox.
     */
    public function getDirections(Request $request): JsonResponse
    {
        $request->validate([
            'origin'      => 'required|array',
            'destination' => 'required|array',
            'waypoints'   => 'nullable|array',
        ]);

        $mapboxToken = config('services.mapbox.access_token');

        if (!$mapboxToken) {
            return response()->json(['success' => false, 'message' => 'Service de cartographie non configuré'], 500);
        }

        try {
            $coordinates   = [];
            $coordinates[] = $request->origin['longitude'] . ',' . $request->origin['latitude'];

            foreach ($request->get('waypoints', []) as $wp) {
                $coordinates[] = $wp['longitude'] . ',' . $wp['latitude'];
            }

            $coordinates[] = $request->destination['longitude'] . ',' . $request->destination['latitude'];
            $coordString   = implode(';', $coordinates);

            $response = Http::get("https://api.mapbox.com/directions/v5/mapbox/driving/{$coordString}", [
                'geometries'  => 'geojson',
                'overview'    => 'full',
                'steps'       => true,
                'annotations' => 'distance,duration',
                'access_token'=> $mapboxToken,
            ]);

            if ($response->successful()) {
                return response()->json(['success' => true, 'data' => $response->json()]);
            }
        } catch (\Exception $e) {
            \Log::error('Erreur Mapbox getDirections : ' . $e->getMessage());
        }

        return response()->json(['success' => false, 'message' => 'Erreur lors du calcul des directions'], 500);
    }

    /**
     * Rafraîchir les données AJAX.
     */
    public function refresh(): JsonResponse
    {
        $user     = Auth::user();
        $proSante = ProSante::where('user_id', $user->id)->first();

        $rendezVous = RendezVous::with(['patient.user', 'patient'])
            ->where('pro_sante_id', $proSante->id)
            ->where('date_heure', '>=', now())
            ->where('statut', '!=', 'ANNULÉ')
            ->orderBy('date_heure', 'asc')
            ->get();

        return response()->json([
            'success'   => true,
            'message'   => 'Données rafraîchies avec succès',
            'metrics'   => $this->calculateMetrics($rendezVous, $proSante),
            'events'    => $this->transformerRendezVousEnEvents($rendezVous),
            'locations' => $this->getLocationsForMap($rendezVous),
            'total'     => $rendezVous->count(),
        ]);
    }

    /**
     * Créer / ouvrir le dossier médical d'un patient depuis la tournée.
     */
    public function createMedicalDossier(Request $request): JsonResponse
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'rdv_id'     => 'nullable|exists:rendez_vous,id',
        ]);

        $patient = Patient::with('user')->findOrFail($request->patient_id);

        return response()->json([
            'success'      => true,
            'message'      => 'Redirection vers la création du dossier médical',
            'redirect_url' => route('dossiers-medicaux.create', [
                'patient_id'   => $patient->id,
                'from_tournee' => true,
            ]),
            'patient' => ['id' => $patient->id, 'nom' => $patient->user->nom . ' ' . $patient->user->prenom],
        ]);
    }

    // ═════════════════════════════════════════════════════════════════════════
    //  HELPERS PRIVÉS
    // ═════════════════════════════════════════════════════════════════════════

    private function calculateMetrics($rendezVous, $proSante): array
    {
        $totalDistance = $this->calculateTotalDistance($rendezVous);

        return [
            'today_appointments'  => $rendezVous->filter(fn($r) => Carbon::parse($r->date_heure)->isToday())->count(),
            'total_distance'      => round($totalDistance, 1),
            'time_savings'        => round($this->calculateTimeSavings($rendezVous, $totalDistance)),
            'efficiency'          => round($this->calculateEfficiency($rendezVous, $proSante)),
            'week_appointments'   => $rendezVous->filter(fn($r) => Carbon::parse($r->date_heure)->between(now()->startOfWeek(), now()->endOfWeek()))->count(),
            'urgent_appointments' => $rendezVous->filter(fn($r) => Carbon::parse($r->date_heure)->diffInHours(now()) <= 24)->count(),
            'total_appointments'  => $rendezVous->count(),
        ];
    }

    private function calculateTotalDistance($rendezVous): float
    {
        $coords = $this->extractCoordinates($rendezVous);
        if (count($coords) < 2) return 0;

        $total = 0;
        for ($i = 0; $i < count($coords) - 1; $i++) {
            $total += $this->haversine($coords[$i][0], $coords[$i][1], $coords[$i + 1][0], $coords[$i + 1][1]);
        }

        return $total * 0.8; // facteur optimisation
    }

    private function calculateTimeSavings($rendezVous, float $dist): float
    {
        if ($rendezVous->count() < 2) return 0;
        return ($rendezVous->count() - 1) * 15 + $dist * 2;
    }

    private function calculateEfficiency($rendezVous, $proSante): float
    {
        if ($rendezVous->isEmpty()) return 0;

        $coords = $this->extractCoordinates($rendezVous);
        $geoFactor = 0;

        if (count($coords) >= 2) {
            $centerLat = array_sum(array_column($coords, 0)) / count($coords);
            $centerLon = array_sum(array_column($coords, 1)) / count($coords);
            $avgDist   = array_sum(array_map(fn($c) => $this->haversine($centerLat, $centerLon, $c[0], $c[1]), $coords)) / count($coords);
            $geoFactor = $avgDist < 5 ? 15 : ($avgDist < 10 ? 10 : ($avgDist < 20 ? 5 : 0));
        }

        $specialtyFactors = ['Cardiologue' => 10, 'Neurologue' => 10, 'Pédiatre' => 8, 'Dermatologue' => 9, 'Ophtalmologue' => 8];
        $specialtyFactor  = $specialtyFactors[$proSante->specialite ?? ''] ?? 5;

        return min(75 + min($rendezVous->count() * 2, 20) + $geoFactor + $specialtyFactor, 95);
    }

    private function extractCoordinates($rendezVous): array
    {
        return $rendezVous
            ->filter(fn($r) => $r->patient?->latitude && $r->patient?->longitude)
            ->map(fn($r)  => [$r->patient->latitude, $r->patient->longitude])
            ->values()
            ->toArray();
    }

    private function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $R    = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a    = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    private function transformerRendezVousEnEvents($rendezVous): array
    {
        return $rendezVous->map(function ($rdv) {
            $dt  = Carbon::parse($rdv->date_heure);
            $end = $dt->copy()->addHour();
            $now = now();
            $d   = $dt->diffInDays($now);
            $color = $dt->isPast() ? '#6b7280' : ($d === 0 ? '#ef4444' : ($d <= 1 ? '#f59e0b' : ($d <= 3 ? '#8b5cf6' : ($d <= 7 ? '#3b82f6' : '#10b981'))));

            return [
                'id'            => $rdv->id,
                'title'         => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                'start'         => $dt->toIso8601String(),
                'end'           => $end->toIso8601String(),
                'color'         => $color,
                'extendedProps' => [
                    'patient_id'   => $rdv->patient_id,
                    'patient_name' => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                    'adresse'      => $rdv->patient->user->adresse,
                    'latitude'     => $rdv->patient->latitude,
                    'longitude'    => $rdv->patient->longitude,
                    'telephone'    => $rdv->patient->user->numero_telephone,
                    'statut'       => $rdv->statut,
                    'motif'        => $rdv->motif,
                ],
            ];
        })->toArray();
    }

    private function getLocationsForMap($rendezVous): array
    {
        $locations = [];
        $index = 1;
        foreach ($rendezVous as $rdv) {
            if ($rdv->patient?->latitude && $rdv->patient?->longitude) {
                $locations[] = [
                    'id'        => $rdv->id,
                    'index'     => $index++,
                    'latitude'  => $rdv->patient->latitude,
                    'longitude' => $rdv->patient->longitude,
                    'title'     => $rdv->patient->user->nom . ' ' . $rdv->patient->user->prenom,
                    'date'      => Carbon::parse($rdv->date_heure)->format('d/m/Y H:i'),
                    'adresse'   => $rdv->patient->user->adresse,
                    'telephone' => $rdv->patient->user->numero_telephone,
                    'statut'    => $rdv->statut,
                ];
            }
        }
        return $locations;
    }

    private function calculateOptimizedRoute(array $locations): ?array
    {
        if (count($locations) < 2) return null;

        $mapboxToken = config('services.mapbox.access_token');

        if ($mapboxToken) {
            try {
                $coords   = array_map(fn($l) => $l['longitude'] . ',' . $l['latitude'], $locations);
                $response = Http::get('https://api.mapbox.com/directions/v5/mapbox/driving/' . implode(';', $coords), [
                    'geometries'   => 'geojson',
                    'overview'     => 'full',
                    'steps'        => true,
                    'access_token' => $mapboxToken,
                ]);
                if ($response->successful() && isset($response->json()['routes'][0])) {
                    $route = $response->json()['routes'][0];
                    return ['distance' => $route['distance'] / 1000, 'duration' => $route['duration'] / 60, 'geometry' => $route['geometry'], 'waypoints' => $locations];
                }
            } catch (\Exception $e) {
                \Log::error('Mapbox API : ' . $e->getMessage());
            }
        }

        return $this->calculateSimpleRoute($locations);
    }

    private function calculateSimpleRoute(array $locations): array
    {
        $totalDistance = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $totalDistance += $this->haversine($locations[$i]['latitude'], $locations[$i]['longitude'], $locations[$i + 1]['latitude'], $locations[$i + 1]['longitude']);
        }
        return ['distance' => $totalDistance, 'duration' => $totalDistance * 2, 'geometry' => null, 'waypoints' => $locations];
    }

    private function nearestNeighborOptimization(array $locations): array
    {
        if (count($locations) <= 1) return $locations;

        $unvisited = $locations;
        $optimized = [];
        $current   = array_shift($unvisited);
        $optimized[] = $current;

        while (!empty($unvisited)) {
            $nearestIdx  = 0;
            $nearestDist = PHP_FLOAT_MAX;
            foreach ($unvisited as $i => $loc) {
                $d = $this->haversine($current['latitude'], $current['longitude'], $loc['latitude'], $loc['longitude']);
                if ($d < $nearestDist) { $nearestDist = $d; $nearestIdx = $i; }
            }
            $current     = $unvisited[$nearestIdx];
            $optimized[] = $current;
            array_splice($unvisited, $nearestIdx, 1);
        }

        return $optimized;
    }

    private function calculateImprovement(array $original, array $optimized): array
    {
        $od = $this->calculateRouteDistance($original);
        $nd = $this->calculateRouteDistance($optimized);
        return [
            'distance_saved'         => max($od - $nd, 0),
            'improvement_percentage' => $od > 0 ? round(($od - $nd) / $od * 100, 1) : 0,
            'original_distance'      => $od,
            'optimized_distance'     => $nd,
        ];
    }

    private function calculateRouteDistance(array $locations): float
    {
        $total = 0;
        for ($i = 0; $i < count($locations) - 1; $i++) {
            $total += $this->haversine($locations[$i]['latitude'], $locations[$i]['longitude'], $locations[$i + 1]['latitude'], $locations[$i + 1]['longitude']);
        }
        return $total;
    }
}