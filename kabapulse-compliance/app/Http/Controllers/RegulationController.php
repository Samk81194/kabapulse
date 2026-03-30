<?php

namespace App\Http\Controllers;

use App\Models\Regulation;
use App\Models\ComplianceRule;
use App\Services\LawInterpreter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Point de terminaison pour l'ingestion des régulations.
 * 
 * Ce contrôleur est le point de départ de la conformité "Smart". On 
 * n'ingère pas que du texte, on ingère de l'intelligence métier.
 */
class RegulationController extends Controller
{
    protected $interpreter;

    public function __construct(LawInterpreter $interpreter)
    {
        $this->interpreter = $interpreter;
    }

    /**
     * Ingestion d'un texte légal brut.
     * 
     * Cette méthode reçoit le texte brut, le persiste, puis déclenche 
     * l'analyse par l'IA via le service LawInterpreter.
     */
    public function ingest(Request $request)
    {
        $request->validate([
            'country'   => 'required|string|max:3', // ex: CI, SN, NE
            'title'     => 'required|string',
            'content'   => 'required|string', // Texte brut de la loi
            'source_url'=> 'nullable|url'
        ]);

        // Création du texte en base pour traçabilité future (audit)
        $regulation = Regulation::create($request->all());

        // On déclenche l'interprétation par l'IA
        $success = $this->interpreter->extractRulesFromRegulation($regulation);

        if ($success) {
            return response()->json([
                'message' => 'Loi ingérée et règles extraites avec succès.',
                'id' => $regulation->id,
                'rules' => $regulation->complianceRules()->get()
            ], 201);
        }

        return response()->json([
            'message' => 'Loi ingérée mais échec de l\'extraction par l\'IA.',
            'id' => $regulation->id
        ], 202); // 202 pour Accepted mais pas fini (Traitement asynchrone)
    }

    /**
     * Récupère toutes les règles actives d'un pays pour validation.
     */
    public function getActiveRules($country)
    {
        // Comm: On récupère les règles qui régissent la transaction en cours.
        return Regulation::where('country', strtoupper($country))
            ->where('is_active', true)
            ->with('complianceRules')
            ->get();
    }
}
