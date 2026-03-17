<?php
// app/Http/Requests/Paiement/CallbackPaytechRequest.php
namespace App\Http\Requests\Paiement;

use Illuminate\Foundation\Http\FormRequest;

class CallbackPaytechRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ref_command' => ['required', 'string'],
            'transactionId' => ['required', 'string'],
            'status' => ['required', 'string'],
            'amount' => ['required', 'numeric'],
            'currency' => ['required', 'string'],
        ];
    }
}