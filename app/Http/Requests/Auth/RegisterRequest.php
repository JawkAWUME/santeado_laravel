<?php
// app/Http/Requests/Auth/RegisterRequest.php
namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use App\Enums\RoleUser;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'sexe' => ['required', 'string', 'in:M,F'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'adresse' => ['nullable', 'string', 'max:500'],
            'numero_telephone' => ['required', 'string', 'max:20'],
            'role' => ['required', 'string', 'in:' . implode(',', array_column(RoleUser::cases(), 'value'))],
            
            // Champs spécifiques aux patients
            'matricule' => ['required_if:role,PATIENT', 'unique:patients,matricule'],
            'date_naissance' => ['required_if:role,PATIENT', 'date'],
            'lieu_naissance' => ['nullable', 'string'],
            'situation_familiale' => ['nullable', 'string'],
            
            // Champs spécifiques aux professionnels de santé
            'specialite' => ['required_if:role,PRO_SANTE', 'string'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Cet email est déjà utilisé.',
            'matricule.unique' => 'Ce matricule est déjà utilisé.',
            'role.in' => 'Le rôle doit être PATIENT, PRO_SANTE ou ADMIN.',
        ];
    }
}