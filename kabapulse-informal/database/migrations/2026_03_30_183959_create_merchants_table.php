<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des marchands (Secteur Informel).
     * 
     * Conçue pour stocker les profils créés via USSD/SMS.
     */
    public function up(): void
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->string('phone_number')->unique()->index(); // Identifiant principal
            $table->string('full_name')->nullable();
            $table->string('market_location')->nullable(); // ex: Adjamé, Treichville
            $table->string('kyc_status')->default('PENDING'); // PENDING, VERIFIED, REJECTED
            $table->string('preferred_language')->default('FR'); // FR, DY (Dioula), BM (Bambara)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchants');
    }
};
