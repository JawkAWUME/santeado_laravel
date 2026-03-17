<?php

namespace App\Services;

use App\Models\Paiement;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaytechService
{
    protected $apiKey;
    protected $apiSecret;
    protected $apiUrl;
    protected $callbackUrl;

    public function __construct()
    {
        $this->apiKey = config('services.paytech.api_key');
        $this->apiSecret = config('services.paytech.api_secret');
        $this->apiUrl = config('services.paytech.api_url', 'https://paytech.sn/api/payment/init');
        $this->callbackUrl = config('services.paytech.callback_url', url('/api/paytech/callback'));
    }

    /**
     * Initier un paiement via PayTech
     */
    public function initierPaiement(float $montant, string $methode, int $paiementId, int $patientId): string
    {
        $refCommand = 'CMD-' . $paiementId . '-' . Str::random(6);

        $payload = [
            'item_price' => $montant,
            'ref_command' => $refCommand,
            'command_name' => 'Paiement consultation Patient ' . $patientId,
            'env' => 'test',
            'currency' => 'XOF',
            'target_payment' => $methode,
            'transactionId' => $paiementId,
            'ipn_url' => $this->callbackUrl,
            'success_url' => 'https://paytech.sn/mobile/success',
            'cancel_url' => 'https://paytech.sn/mobile/cancel',
        ];

        $headers = [
            'API_KEY' => $this->apiKey,
            'API_SECRET' => $this->apiSecret,
            'Content-Type' => 'application/json',
        ];

        try {
            $response = Http::withHeaders($headers)
                ->post($this->apiUrl, $payload);

            if ($response->successful() && $response->json('redirect_url')) {
                return $response->json('redirect_url');
            }

            Log::error('Réponse PayTech invalide', ['response' => $response->body()]);
            throw new \RuntimeException('Réponse PayTech invalide: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('Erreur lors de l\'appel à PayTech', ['error' => $e->getMessage()]);
            throw new \RuntimeException('Erreur lors de l\'appel à PayTech: ' . $e->getMessage());
        }
    }
}