<?php
// app/Http/Requests/Teleconsultation/PlanifierTeleconsultationRequest.php
namespace App\Http\Requests\Teleconsultation;

use Illuminate\Foundation\Http\FormRequest;

class PlanifierTeleconsultationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'pro_sante_id' => ['required', 'exists:pro_santes,id'],
            'date_heure' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string'],
        ];
    }
}