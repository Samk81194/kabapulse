<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Client de communication avec KabaCompliance.
 * 
 * Ce service permet au module Informal d'interroger la "source de vérité" 
 * réglementaire pour savoir si une action marchande est autorisée.
 */
class ComplianceClient
{
    protected $baseUrl;

    public function __construct()
    {
        // Comm: En production, on utilisera une variable d'environnement COMPLIANCE_API_URL.
        $this->baseUrl = env('COMPLIANCE_API_URL', 'http://localhost:8001/api');
    }

    /**
     * Vérifie si un montant est autorisé pour un pays.
     */
    public function checkTransactionAllowed($country, $amount)
    {
        try {
            $response = Http::get("{$this->baseUrl}/regulation/rules/{$country}");

            if ($response->successful()) {
                $rules = $response->json();
                
                // Comm: On filtre ici les règles de type 'MAX_DAILY_TRANSFER'.
                foreach ($rules as $regulation) {
                    foreach ($regulation['compliance_rules'] as $rule) {
                        if ($rule['rule_key'] === 'MAX_DAILY_TRANSFER_UEMOA' && $amount > (int)$rule['rule_value']) {
                            return [
                                'allowed' => false,
                                'reason' => "Le montant dépasse la limite légale de {$rule['rule_value']} FCFA."
                            ];
                        }
                    }
                }
            }

            return ['allowed' => true];
        } catch (\Exception $e) {
            Log::error("Échec de la connexion au service Compliance : " . $e->getMessage());
            // Comm: Fail-safe. En cas de coupure du service, on bloque par précaution (Prudence BCEAO).
            return ['allowed' => false, 'reason' => 'Service de vérification indisponible.'];
        }
    }
}
