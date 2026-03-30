# KabaPulse API Implementation Plan (Phase 1 : Scaffolding & Compliance)

**Goal:** Initialisation robuste des deux micro-services et mise en place de la conformité réglementaire (Ingestion de lois).
**Architecture:** Modulaire (B dépend de A pour la validation).
**Tech Stack:** Laravel 11, Prism (LLM), Spatie Media Library (pour les PDF de lois), Africa's Talking (Mocking USSD).
---

### Task 1: Initialisation Multi-Serveur
**Files:**
- Create: `kabapulse-informal/`
- Create: `kabapulse-compliance/`

**Step 1: Scaffolding des projets Laravel**
```bash
# Dans C:\Users\Sam_k\OneDrive\Bureau\Projets & Travail\kabapulse
composer create-project laravel/laravel kabapulse-informal
composer create-project laravel/laravel kabapulse-compliance
```
**Step 2: Configuration API sur les deux services**
```bash
# Dans chaque dossier :
php artisan install:api
```
**Step 3: Commit initial**
```bash
git init
git add .
git commit -m "chore: setup des micro-services KabaPulse"
```

---

### Task 2: Service Compliance - Ingestion de Lois
**Files:**
- Create: `kabapulse-compliance/app/Models/Regulation.php`
- Create: `kabapulse-compliance/app/Http/Controllers/RegulationController.php`
- Test: `kabapulse-compliance/tests/Feature/RegulationIngestionTest.php`

**Step 1: Write the failing test**
```php
public function test_can_ingest_regulation_text()
{
    $response = $this->postJson('/api/regulation/ingest', [
        'country' => 'CI',
        'content' => 'Le plafond journalier des transferts est de 2 000 000 FCFA.',
        'metadata' => ['source' => 'Journal Officiel']
    ]);
    $response->assertStatus(201);
}
```
**Step 2: Implement minimal model & migration**
```php
// Migration: Table regulations(id, country, content, rules_json, active)
```
**Step 3: Implement extraction logic (Mock Gemini for now)**
```php
// app/Http/Controllers/RegulationController.php
// Commentaire : On extrait ici la règle via LLM pour la transformer en JSON exploitable par l'API USSD.
```

---

### Task 3: Service Informal - Inscription Marchand
**Files:**
- Create: `kabapulse-informal/app/Http/Controllers/UssdController.php`
- Test: `kabapulse-informal/tests/Feature/UssdRegistrationTest.php`

**Step 1: Write the failing test for USSD**
```php
public function test_merchant_can_register_via_ussd()
{
    $response = $this->postJson('/api/ussd/callback', [
        'phoneNumber' => '+2250707070707',
        'text' => '1*Kouassi*Adjamé', // Menu 1: Inscription
        'sessionId' => 'abc-123'
    ]);
    $response->assertSee('Inscription réussie');
}
```
**Step 2: Implement logic**
```php
// app/Http/Controllers/UssdController.php
// Comm: Gestionnaire de menus USSD pour les marchands sans smartphones.
```

---

### Task 4: Orchestration Compliance Check
**Step 1:** KabaInformal appelle KabaCompliance via Guzzle avant de valider l'inscription.
**Step 2:** Test d'intégration bout-en-bout.
