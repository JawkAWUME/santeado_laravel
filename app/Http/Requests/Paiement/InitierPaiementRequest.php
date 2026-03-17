<?php
// app/Http/Requests/Paiement/InitierPaiementRequest.php
namespace App\Http\Requests\Paiement;

use Illuminate\Foundation\Http\FormRequest;

class InitierPaiementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'montant' => ['required', 'numeric', 'min:100'],
            'methode' => ['required', 'string', 'in:Carte,Orange Money,Wave,Virement'],
            'patient_id' => ['required', 'exists:patients,id'],
            'professionnel_id' => ['required', 'exists:pro_santes,id'],
            'description' => ['nullable', 'string', 'max:500'],
        ];
    }
}