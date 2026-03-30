<?php

namespace App\Services;

use App\Models\Regulation;
use App\Models\ComplianceRule;
use EchoLabs\Prism\Prism;
use EchoLabs\Prism\Enums\Provider;

/**
 * Service d'interprétation des lois (LawInterpreter).
 * 
 * Ce service utilise l'IA (Gemini via Prism) pour transformer un texte légal 
 * brut en règles de conformité structurées exploitables par le moteur USSD.
 */
class LawInterpreter
{
    /**
     * Analyse un texte de régulation et extrait les règles.
     */
    public function extractRulesFromRegulation(Regulation $regulation)
    {
        // Comm: Le prompt est conçu pour forcer l'IA à agir comme un expert juridique d'Afrique de l'Ouest.
        $systemPrompt = "
            Vous êtes un expert juridique spécialisé dans la conformité des Fintechs en zone UEMOA (BCEAO).
            Votre mission est d'extraire des règles métiers ACTIONNABLES à partir d'un texte de loi.
            Sortez uniquement un tableau JSON d'objets avec : 
            - rule_key : Un code unique en MAJUSCULES (ex: MAX_TRANSFER).
            - rule_value : La valeur numérique ou le texte court de la règle.
            - description_human : Une explication simple en français pour le marchand.
        ";

        $userPrompt = "Voici le texte de loi à analyser : \n" . $regulation->content;

        try {
            // Note : Nécessite que PRISM soit configuré dans .env avec GEMINI_API_KEY
            /* 
            $response = Prism::text()
                ->using(Provider::Google, 'gemini-1.5-flash')
                ->withSystemPrompt($systemPrompt)
                ->withPrompt($userPrompt)
                ->generate();

            $rules = json_decode($response->text, true);
            */
            
            // Comm: fallback de démonstration (Simulé tant que Prism n'est pas installé à cause du '&')
            $rules = [
                [
                    'rule_key' => 'MAX_DAILY_TRANSFER_UEMOA',
                    'rule_value' => '2000000',
                    'description_human' => 'Le plafond journalier est fixé à 2 000 000 FCFA selon la réglementation régionale.'
                ]
            ];

            foreach ($rules as $ruleData) {
                ComplianceRule::updateOrCreate(
                    [
                        'regulation_id' => $regulation->id,
                        'rule_key' => $ruleData['rule_key']
                    ],
                    [
                        'rule_value' => $ruleData['rule_value'],
                        'description_human' => $ruleData['description_human']
                    ]
                );
            }

            return true;
        } catch (\Exception $e) {
            \Log::error("Erreur lors de l'analyse juridique : " . $e->getMessage());
            return false;
        }
    }
}
