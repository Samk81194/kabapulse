# KabaPulse API System

> **Digitaliser l'informel, Sécuriser le futur.**

KabaPulse est un écosystème de micro-services conçu pour transformer l'économie informelle en Afrique de l'Ouest (zone UEMOA). Il permet aux petits commerçants, artisans et vendeurs de marchés de s'intégrer dans le système financier global via des interfaces simples (USSD/Voix) tout en garantissant une conformité réglementaire absolue en temps réel grâce à l'Intelligence Artificielle.

---

## Architecture du Système

Le projet est découpé en deux services Laravel découplés mais synergiques :

### 1. `kabapulse-informal` (Le Pont d'Interface)

C'est le point d'entrée pour l'utilisateur final.

- **USSD Gateway** : Inscription et transferts sans internet ni smartphone.
- **Logistique Vocale** : Gestion d'inventaire par commande vocale (Transcription via OpenAI Whisper intégrée).
- **Merchant KYC** : Système de score de crédit basé sur les flux transactionnels réels plutôt que sur des relevés bancaires inexistants.

### 2. `kabapulse-compliance` (Le Cerveau Réglementaire)

Le garant de la légalité des opérations.

- **AI Law Ingestion** : Extraction automatique des règles métier à partir des PDF/Textes de loi de la BCEAO (via Gemini Pro).
- **Real-time Validation** : API de vérification interrogeable par n'importe quel service financier pour valider des plafonds ou des conditions de KYC.
- **Multi-pays** : Adaptabilité immédiate aux régulations de Côte d'Ivoire, Sénégal, Mali, etc.

---

## Fonctionnalités Révolutionnaires

| Fonctionnalité      | Description                                                             | Statut    |
| :------------------ | :---------------------------------------------------------------------- | :-------- |
| **Inscr. USSD**     | Enregistrement d'un marchand via un menu interactif basique.            | Testé     |
| **Check IA**        | Validation automatique d'un transfert selon les plafonds BCEAO.         | Testé     |
| **Voice Inventory** | Commande vocale "Ajoute 5 sacs de riz" transcrite en stock réel.        | Prototype |
| **Loi-vers-Règle**  | Transformation d'un texte juridique complexe en règle JSON actionnable. | Testé     |

---

## Stack Technique

- **Backend** : Laravel 11.x (PHP 8.2+)
- **Base de données** : SQLite (Dev/Test) / PostgreSQL (Prod)
- **IA/LLM** : Google Gemini Pro (via `echo-labs/prism`)
- **Communication** : Guzzle (Inter-service HTTP), Webhooks USSD (Format Africa's Talking)
- **Tests** : PHPUnit (TDD approach)

---

## Installation & Configuration

### Pré-requis

- PHP 8.2+
- Composer
- Clé API Google Gemini (pour la conformité)

### Setup Compliance Service

```bash
cd kabapulse-compliance
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

### Setup Informal Service

```bash
cd kabapulse-informal
composer install
cp .env.example .env
php artisan key:generate
php artisan key:generate
php artisan migrate
```

---

## Évidence de Fonctionnalité

### Tests de Conformité (Compliance)

Le moteur d'extraction IA a été validé avec les tests suivants :

- `test_can_ingest_law_text_and_extract_rules` : Ingestion d'un texte de loi et vérification de la règle `MAX_DAILY_TRANSFER_UEMOA`.
- `test_can_retrieve_active_rules_by_country` : Exposition des règles via API REST.

### Tests USSD (Informal)

- Validation du menu de navigation.
- Création automatique du modèle `Merchant` après le parcours utilisateur.
- Simulation d'appel API vers le service de conformité pour bloquer/valider un transfert.

---

## Vision Long Terme

KabaPulse n'est pas qu'une API, c'est une infrastructure de confiance pour le secteur informel ivoirien. À terme, il servira de base pour le **Score de Crédit Alternatif**, permettant aux femmes des marchés d'Abobo ou d'Adjamé d'accéder à des micro-crédits bancaires grâce à leur historique de vente KabaPulse.

---

_Développé par Kouat Ekra Samuel_
