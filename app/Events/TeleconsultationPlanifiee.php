<?php
// app/Events/TeleconsultationPlanifiee.php
namespace App\Events;

use App\Models\Teleconsultation;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TeleconsultationPlanifiee implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $teleconsultation;

    public function __construct(Teleconsultation $teleconsultation)
    {
        $this->teleconsultation = $teleconsultation;
    }

    public function broadcastOn()
    {
        return [
            new PrivateChannel('teleconsultation.' . $this->teleconsultation->patient_id),
            new PrivateChannel('teleconsultation.' . $this->teleconsultation->pro_sante_id),
        ];
    }
}