<?php
// app/Http/Requests/Teleconsultation/EnvoyerMessageRequest.php
namespace App\Http\Requests\Teleconsultation;

use Illuminate\Foundation\Http\FormRequest;

class EnvoyerMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $teleconsultation = $this->route('teleconsultation');
        return $teleconsultation && (
            $this->user()->id === $teleconsultation->patient_id ||
            $this->user()->id === $teleconsultation->pro_sante_id
        );
    }

    public function rules(): array
    {
        return [
            'contenu' => ['required', 'string', 'max:2000'],
        ];
    }
}