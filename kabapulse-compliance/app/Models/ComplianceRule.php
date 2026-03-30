<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle pour les règles de conformité extraites.
 * 
 * Ce modèle traduit "La loi dit X" en une règle JSON quantifiable que l'API USSD
 * pourra consulter instantanément avant chaque transaction.
 */
class ComplianceRule extends Model
{
    protected $fillable = [
        'regulation_id',
        'rule_key', // ex: max_daily_transfer, min_kyc_level
        'rule_value', // Valeur structurée (JSON ou String)
        'description_human' // Explication simplifiée pour le marchand
    ];

    /**
     * Chaque règle est liée à son texte de loi originel pour traçabilité (audit).
     */
    public function regulation(): BelongsTo
    {
        return $this->belongsTo(Regulation::class);
    }
}
