<?php
// app/Http/Requests/Admin/StoreAdminRequest.php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create-admin');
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
            
            // Champs spécifiques admin
            'niveau_acces' => ['required', 'string', 'in:COMPLET,LIMITE'],
            'est_super_admin' => ['boolean'],
            'departement' => ['nullable', 'string'],
            'permissions_speciales' => ['nullable', 'string'],
        ];
    }
}