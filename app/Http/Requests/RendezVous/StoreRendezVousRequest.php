<?php
// app/Http/Requests/RendezVous/StoreRendezVousRequest.php
namespace App\Http\Requests\RendezVous;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRendezVousRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'pro_sante_id' => ['nullable', 'exists:pro_santes,id'],
            'date_heure' => ['required', 'date', 'after:now'],
            'specialite' => ['nullable', 'string', 'max:255'],
            
            // Pour la recherche automatique de professionnel
            'recherche_auto' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'date_heure.after' => 'La date du rendez-vous doit être ultérieure à maintenant.',
        ];
    }
}