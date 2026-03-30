<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Services\ComplianceClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Moteur USSD KabaBridge - Pont entre informel et conformité.
 */
class UssdController extends Controller
{
    protected $compliance;

    public function __construct(ComplianceClient $compliance)
    {
        $this->compliance = $compliance;
    }

    /**
     * Webhook principal de la passerelle USSD.
     */
    public function handle(Request $request)
    {
        $sessionId   = $request->get('sessionId');
        $phoneNumber = $request->get('phoneNumber');
        $text        = (string) $request->get('text', '');

        $text = trim($text, '* ');
        
        if ($text == "") {
            $response  = "CON KabaPulse (CI)\n";
            $response .= "1. S'enregistrer\n";
            $response .= "2. Faire un Transfert";
            return response($response)->header('Content-Type', 'text/plain');
        }

        $parts = explode('*', $text);
        $level = count($parts);
        $prefix = $parts[0];

        $response = "";

        if ($prefix == "1") {
            switch ($level) {
                case 1:
                    $response = "CON Votre NOM (ex: Kouassi) :";
                    break;
                case 2:
                    $response = "CON Votre VILLE (ex: Adjamé) :";
                    break;
                default:
                    $this->registerMerchant($phoneNumber, $parts[1] ?? 'Inconnu', $parts[2] ?? 'Inconnu');
                    $response = "END Inscription réussie. Bienvenue sur KabaBridge !";
                    break;
            }
        } else if ($prefix == "2") {
            switch ($level) {
                case 1:
                    $response = "CON Entrez le MONTANT (FCFA) :";
                    break;
                case 2:
                    $amount = (int)($parts[1] ?? 0);
                    $check = $this->compliance->checkTransactionAllowed('CI', $amount);
                    if ($check['allowed']) {
                        $response = "END Transfert de {$amount} FCFA validé (Conforme UEMOA).";
                    } else {
                        $response = "END ERREUR: " . $check['reason'];
                    }
                    break;
                default:
                    $response = "END Option de transfert invalide.";
                    break;
            }
        } else {
            $response = "END Option invalide.";
        }

        return response($response)->header('Content-Type', 'text/plain');
    }

    private function registerMerchant($phone, $name, $location)
    {
        return Merchant::updateOrCreate(
            ['phone_number' => $phone],
            [
                'full_name' => $name,
                'market_location' => $location,
                'kyc_status' => 'PENDING'
            ]
        );
    }
}
