<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Récupérer les notifications de l'utilisateur
     */
    public function getUserNotifications($userId, $limit = 20)
    {
        return Notification::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Créer une notification de rendez-vous
     */
    public function createRendezVousNotification($rendezVous, $titre, $message)
    {
        return Notification::create([
            'user_id' => $rendezVous->patient_id,
            'type' => 'RDV_CONFIRME',
            'titre' => $titre,
            'message' => $message,
            'lien' => route('rendez-vous.show', $rendezVous->id),
            'lu' => false,
        ]);
    }

    /**
     * Créer un rappel de dossier médical
     */
    public function createDossierMedicalRappel($userId)
    {
        return Notification::create([
            'user_id' => $userId,
            'type' => 'DOSSIER_MEDICAL',
            'titre' => 'Dossier médical incomplet',
            'message' => 'Votre dossier médical n\'est pas complet. Veuillez le mettre à jour.',
            'lien' => route('dossiers-medicaux.create'),
            'lu' => false,
        ]);
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead($notificationId)
    {
        $notification = Notification::findOrFail($notificationId);
        $notification->lu = true;
        $notification->save();
        
        return $notification;
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('lu', false)
            ->update(['lu' => true]);
    }

    /**
     * Obtenir le nombre de notifications non lues
     */
    public function getUnreadCount($userId)
    {
        return Notification::where('user_id', $userId)
            ->where('lu', false)
            ->count();
    }
}