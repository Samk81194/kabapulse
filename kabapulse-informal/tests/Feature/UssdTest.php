<?php

namespace Tests\Feature;

use App\Models\Merchant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Tests moteur USSD pour marchands de l'informel (KabaPulse).
 * 
 * On vérifie ici l'interaction avec le service de conformité externe (mocké) 
 * et la gestion des menus interactifs.
 */
class UssdTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test de l'inscription d'un marchand complet (flux USSD).
     */
    public function test_merchant_can_register_via_ussd_menu()
    {
        $phone = '+2250700112233';

        // Comm: On simule le parcours menu à menu.
        // 1. Initialisation
        $response = $this->postJson('/api/ussd/callback', ['phoneNumber' => $phone, 'text' => ""]);
        $response->assertStatus(200);
        $response->assertSeeText('KabaPulse');

        // 2. Sélection Inscription (Option 1)
        $response = $this->postJson('/api/ussd/callback', ['phoneNumber' => $phone, 'text' => "1"]);
        $response->assertStatus(200);
        $response->assertSeeText('NOM');

        // 3. Envoi du Nom
        $response = $this->postJson('/api/ussd/callback', ['phoneNumber' => $phone, 'text' => "1*Samuel"]);
        $response->assertSee('VILLE');

        // 4. Envoi de la localisation (Fin)
        $response = $this->postJson('/api/ussd/callback', ['phoneNumber' => $phone, 'text' => "1*Samuel*Adjame"]);
        $response->assertSee('Inscription réussie');
        
        // Coeur métier : on vérifie que le marchand est créé en base.
        $this->assertDatabaseHas('merchants', [
            'phone_number' => $phone,
            'full_name'    => 'Samuel',
            'market_location' => 'Adjame'
        ]);
    }

    /**
     * Test de validation d'un transfert avec check de conformité (Guzzle Mock).
     */
    public function test_transfer_validation_with_compliance_check()
    {
        $phone = '+2250700112233';

        // Comm: On moque la réponse du service de conformité (Plafond 2M).
        Http::fake([
            '*/api/regulation/rules/*' => Http::response([
                [
                    'country' => 'CI',
                    'compliance_rules' => [
                        ['rule_key' => 'MAX_DAILY_TRANSFER_UEMOA', 'rule_value' => '2000000']
                    ]
                ]
            ], 200),
        ]);

        // TEST 1 : En-dessous du plafond (OK)
        $response = $this->postJson('/api/ussd/callback', [
            'phoneNumber' => $phone, 
            'text' => "2*500000" // 500 000 FCFA
        ]);
        $response->assertSee('Transfert de 500000 FCFA validé');

        // TEST 2 : Au-dessus du plafond (REJET)
        $response = $this->postJson('/api/ussd/callback', [
            'phoneNumber' => $phone, 
            'text' => "2*5000000" // 5 000 000 FCFA
        ]);
        $response->assertSee('dépasse la limite légale');
    }

    /**
     * Test de la réception d'une commande vocale (Placeholder).
     */
    public function test_voice_inventory_placeholder()
    {
        $response = $this->postJson('/api/inventory/voice');
        $response->assertStatus(200);
        $response->assertJson(['message' => 'Transcription vocale... en attente de Whisper.']);
    }
}
