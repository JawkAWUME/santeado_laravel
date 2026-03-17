<?php

namespace App\Http\Controllers\Api;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct()
    { $this->middleware('auth:sanctum'); }

    /** GET /notifications/user/{userId} — Notifications d'un utilisateur triées */
    public function byUser(int $userId): JsonResponse
    {
        $notifications = Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')->get();
        return response()->json($notifications);
    }

    /** POST /notifications — Créer une notification */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:RDV_CONFIRME,DOSSIER_MEDICAL,RAPPEL_RDV,AUTRE,SYSTEME',
            'titre' => 'required|string|max:255',
            'message' => 'required|string',
            'utilisateurId' => 'required|exists:users,id',
            'lien' => 'nullable|string',
            'data' => 'nullable|array',
        ]);

        $notif = Notification::create([
            'user_id' => $validated['utilisateurId'],
            'type' => $validated['type'],
            'titre' => $validated['titre'],
            'message' => $validated['message'],
            'lien' => $validated['lien'] ?? null,
            'data' => $validated['data'] ?? null,
            'lu' => false,
        ]);

        // Mapper vers le format Angular (camelCase)
        return response()->json($this->mapNotif($notif), 201);
    }

    /** PATCH /notifications/{id}/read — Marquer comme lue */
    public function markAsRead(int $id): JsonResponse
    {
        $notif = Notification::findOrFail($id);
        $notif->update(['lu' => true]);
        return response()->json(['success' => true]);
    }

    /** PATCH /notifications/user/{userId}/read-all — Tout marquer comme lu */
    public function markAllAsRead(int $userId): JsonResponse
    {
        Notification::where('user_id', $userId)->update(['lu' => true]);
        return response()->json(['success' => true]);
    }

    /** DELETE /notifications/{id} */
    public function destroy(int $id): JsonResponse
    {
        Notification::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    /** Mapper la notification vers le format camelCase attendu par Angular */
    private function mapNotif(Notification $n): array
    {
        return [
            'id' => (string) $n->id, // Angular attend un string
            'type' => $n->type,
            'titre' => $n->titre,
            'message' => $n->message,
            'utilisateurId' => (string) $n->user_id,
            'lien' => $n->lien,
            'dateCreation' => $n->created_at?->toISOString(),
            'lu' => (bool) $n->lu,
            'data' => $n->data,
        ];
    }
}