<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécuter la création des tables pour le socle de conformité.
     * 
     * On définit ici les deux tables fondamentales : 
     * les textes (regulations) et leurs règles (compliance_rules).
     */
    public function up(): void
    {
        Schema::create('regulations', function (Blueprint $table) {
            $table->id();
            $table->string('country', 3)->default('CI')->index();
            $table->string('title');
            $table->longText('content')->nullable(); // Texte complet de la loi
            $table->string('source_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('compliance_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('regulation_id')->constrained()->onDelete('cascade');
            $table->string('rule_key')->index(); // ex: MAX_MONEY_TRANSFER
            $table->text('rule_value'); // Stocké en string ou JSON
            $table->text('description_human')->nullable(); // Utile pour les retours SMS/USSD
            $table->timestamps();
        });
    }

    /**
     * Revenir en arrière en cas de pépin (Rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('compliance_rules');
        Schema::dropIfExists('regulations');
    }
};
