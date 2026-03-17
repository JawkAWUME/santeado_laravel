<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Firebase\JWT\JWT;
use Carbon\Carbon;

class JitsiTokenController extends Controller
{
    private $appId;
    private $appSecret;

    public function __construct()
    {
        $this->appId = config('services.jitsi.app_id');
        $this->appSecret = config('services.jitsi.app_secret');
    }

    /**
     * @OA\Post(
     *     path="/api/jitsi/generate-token",
     *     summary="Générer un token Jitsi pour une téléconsultation",
     *     tags={"Téléconsultation"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"room", "user"},
     *             @OA\Property(property="room", type="string", description="Nom de la salle"),
     *             @OA\Property(property="user", type="object", description="Informations de l'utilisateur",
     *                 @OA\Property(property="id", type="string"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="email", type="string", format="email"),
     *                 @OA\Property(property="role", type="string", enum={"patient", "medecin", "admin"})
     *             ),
     *             @OA\Property(property="moderator", type="boolean", description="Si l'utilisateur est modérateur")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Token généré avec succès"
     *     )
     * )
     */
    public function generateToken(Request $request): JsonResponse
    {
        $request->validate([
            'room' => 'required|string',
            'user' => 'required|array',
            'user.id' => 'required|string',
            'user.name' => 'required|string',
            'user.email' => 'required|email',
            'user.role' => 'required|string|in:patient,medecin,admin',
            'moderator' => 'boolean',
        ]);

        $room = $request->room;
        $user = $request->user;
        $moderator = $request->moderator ?? false;

        $payload = [
            'context' => [
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'avatar' => null,
                    'moderator' => $moderator,
                ],
                'features' => [
                    'livestreaming' => true,
                    'recording' => true,
                    'outbound-call' => true,
                ],
            ],
            'aud' => $this->appId,
            'iss' => $this->appId,
            'sub' => 'jitsi',
            'room' => $room,
            'exp' => Carbon::now()->addHours(2)->timestamp,
            'iat' => Carbon::now()->timestamp,
            'nbf' => Carbon::now()->timestamp,
        ];

        $token = JWT::encode($payload, $this->appSecret, 'HS256');

        return response()->json([
            'success' => true,
            'token' => $token,
            'room' => $room,
            'expires_in' => 7200, // 2 heures en secondes
            'server_url' => config('services.jitsi.server_url', 'https://meet.jit.si'),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/jitsi/create-room",
     *     summary="Créer une salle de téléconsultation",
     *     tags={"Téléconsultation"},
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"patient_id", "pro_sante_id"},
     *             @OA\Property(property="patient_id", type="integer"),
     *             @OA\Property(property="pro_sante_id", type="integer"),
     *             @OA\Property(property="subject", type="string", description="Sujet de la consultation")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Salle créée avec succès"
     *     )
     * )
     */
    public function createRoom(Request $request): JsonResponse
    {
        $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'pro_sante_id' => 'required|integer|exists:pro_santes,id',
            'subject' => 'nullable|string|max:255',
        ]);

        // Générer un identifiant unique pour la salle
        $roomId = 'teleconsult-' . Str::random(8) . '-' . time();
        
        // URL complète de la salle
        $serverUrl = config('services.jitsi.server_url', 'https://meet.jit.si');
        $roomUrl = $serverUrl . '/' . $roomId;

        return response()->json([
            'success' => true,
            'room_id' => $roomId,
            'room_url' => $roomUrl,
            'message' => 'Salle de téléconsultation créée avec succès'
        ]);
    }

    /**
     * @OA\Get(
     *     path="/api/jitsi/room-info/{roomId}",
     *     summary="Obtenir les informations d'une salle",
     *     tags={"Téléconsultation"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="roomId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Informations de la salle"
     *     )
     * )
     */
    public function roomInfo($roomId): JsonResponse
    {
        return response()->json([
            'success' => true,
            'room_id' => $roomId,
            'server_url' => config('services.jitsi.server_url'),
            'features' => [
                'recording' => true,
                'livestreaming' => true,
                'chat' => true,
                'screen_sharing' => true,
            ],
            'max_participants' => 10,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/jitsi/end-room/{roomId}",
     *     summary="Terminer une session de téléconsultation",
     *     tags={"Téléconsultation"},
     *     security={{"bearerAuth":{}}},
     *     @OA\Parameter(
     *         name="roomId",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Session terminée"
     *     )
     * )
     */
    public function endRoom($roomId): JsonResponse
    {
        // Logique pour terminer une session
        // Cela pourrait impliquer de mettre à jour l'état dans la base de données
        // ou d'appeler une API Jitsi pour fermer la salle

        return response()->json([
            'success' => true,
            'message' => 'Session de téléconsultation terminée',
            'room_id' => $roomId,
            'ended_at' => now()->toISOString(),
        ]);
    }

     public function generateTokenCompat(Request $request): JsonResponse
    {
        $request->validate(['roomName' => 'required|string', 'userName' => 'required|string']);

        // Adapter le format query-param vers le format attendu par generateToken()
        $user = auth()->user();
        $syntheticRequest = new Request([
            'room' => $request->roomName,
            'user' => [
                'id' => (string) ($user->id ?? 'guest'),
                'name' => $request->userName,
                'email' => $request->userEmail ?? $user?->email ?? 'guest@santeado.sn',
                'role' => $user?->role === 'PRO_SANTE' ? 'medecin' : 'patient',
            ],
            'moderator' => $user?->role === 'PRO_SANTE',
        ]);

        return $this->generateToken($syntheticRequest);
    }
}