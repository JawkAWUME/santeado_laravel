<?php
// app/Events/RendezVousPlanifie.php
namespace App\Events;

use App\Models\RendezVous;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class RendezVousPlanifie implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $rendezVous;

    public function __construct(RendezVous $rendezVous)
    {
        $this->rendezVous = $rendezVous;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('rendezvous.' . $this->rendezVous->patient_id);
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->rendezVous->id,
            'date_heure' => $this->rendezVous->date_heure,
            'statut' => $this->rendezVous->statut,
            'patient' => $this->rendezVous->patient->user->nom . ' ' . $this->rendezVous->patient->user->prenom,
            'pro_sante' => $this->rendezVous->proSante->user->nom . ' ' . $this->rendezVous->proSante->user->prenom,
        ];
    }
}