<?php

namespace Tests\Feature;

use App\Models\Regulation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests de l'API de Conformité (Compliance).
 * 
 * On vérifie ici que l'ingestion de lois fonctionne et que le système
 * est capable de restituer les règles extraites par l'IA.
 */
class RegulationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test de l'ingestion d'un texte de loi UEMOA/BCEAO.
     */
    public function test_can_ingest_law_text_and_extract_rules()
    {
        $payload = [
            'country' => 'CI',
            'title'   => 'Règlementation des transferts monétaires 2026',
            'content' => 'Le plafond journalier des transferts est fixé à 2 000 000 FCFA pour tous les commerçants.',
            'source_url' => 'https://bceao.int/regulations/transferts'
        ];

        $response = $this->postJson('/api/regulation/ingest', $payload);

        // Comm: On s'assure d'abord du code de statut pour éviter les faux-positifs
        $response->assertStatus(201);
        
        // Vérification de la structure JSON renvoyée
        $response->assertJsonStructure([
            'message',
            'id',
            'rules' => [
                '*' => ['rule_key', 'rule_value', 'description_human']
            ]
        ]);

        $this->assertDatabaseHas('compliance_rules', ['rule_key' => 'MAX_DAILY_TRANSFER_UEMOA']);
    }

    public function test_can_retrieve_active_rules_by_country()
    {
        $regulation = Regulation::create([
            'country' => 'CI',
            'title'   => 'Loi Test',
            'content' => 'Texte de loi...',
            'is_active' => true
        ]);

        $regulation->complianceRules()->create([
            'rule_key' => 'TEST_RULE',
            'rule_value' => '100',
            'description_human' => 'Règle de test.'
        ]);

        $response = $this->getJson('/api/regulation/rules/CI');

        $response->assertStatus(200);
        
        // Comme c'est une collection de règlements, on vérifie la présence de la règle dans le premier
        $response->assertJsonFragment(['rule_key' => 'TEST_RULE']);
    }
}
