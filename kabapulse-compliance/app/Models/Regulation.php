<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle représentant un texte de loi ou règlement brut.
 * 
 * Il s'agit du point d'entrée pour l'ingestion automatique de la conformité.
 * On y stocke le contenu brut (PDF transcrit ou texte) avant l'extraction par l'IA.
 */
class Regulation extends Model
{
    protected $fillable = [
        'country', // ex: CI, SN, BF...
        'title',
        'content', // Texte brut de la loi
        'source_url',
        'is_active'
    ];

    /**
     * Chaque règlement peut générer plusieurs règles métiers concrètes.
     */
    public function complianceRules(): HasMany
    {
        return $this->hasMany(ComplianceRule::class);
    }
}
