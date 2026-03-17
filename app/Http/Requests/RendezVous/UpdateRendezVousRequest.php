<?php
// app/Http/Requests/RendezVous/UpdateRendezVousRequest.php
namespace App\Http\Requests\RendezVous;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRendezVousRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update-rendezvous', $this->route('rendezvous'));
    }

    public function rules(): array
    {
        return [
            'date_heure' => ['sometimes', 'date', 'after:now'],
            'statut' => ['sometimes', 'string', 'in:EN_ATTENTE,VALIDÉ,ANNULÉ,NON_HONORE'],
        ];
    }
}