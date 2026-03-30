# DESIGN : KabaPulse API (The Informal Engine)

**Auteurs :** Sam_k & Antigravity (IA)  
**Date :** 30 mars 2026  
**Localisation :** Côte d'Ivoire / UEMOA  
**Mission :** Digitaliser l'économie réelle informelle tout en garantissant une conformité réglementaire intelligente.

---

## 1. Vision et Objectifs
KabaPulse est un pont technologique. L'économie informelle africaine tourne sur du cash, de l'oralité et du SMS/USSD. KabaPulse transforme ces canaux en données structurées, auditables et conformes aux lois en vigueur (BCEAO, KYC, Taxe CI).

### Objectifs Clés
- **Inclusion :** Permettre à un marchand sans smartphone de gérer son stock et ses factures.
- **Sécurité :** Vérifier que chaque mouvement de fonds respecte les limites réglementaires.
- **Intelligence :** Transcription automatique des commandes vocales en langues locales.

---

## 2. Architecture Modulaire (Option 2)

Le système est découplé pour une scalabilité maximale.

### Service A : KabaInformal (User-Facing)
- **Canaux :** USSD (Gateway Africa's Talking), SMS, WhatsApp API, Voice.
- **Fonctionnalités :** 
    - `/merchant/register` (Via SMS/USSD).
    - `/inventory/voice` (Whisper API pour Dioula/Bambara/Français).
    - `/invoice/whatsapp` (Génération PDF).
- **Intégration B :** Envoie des requêtes de conformité avant toute action sensible.

### Service B : KabaCompliance (ReguGuard)
- **Moteur :** RAG (Retrieval-Augmented Generation) sur les textes de lois ivoiriens et UEMOA.
- **Workflow :** 
    - Un texte de loi est ingéré (`/regulation/ingest`).
    - L'IA extrait les règles critiques (ex: plafond de transfert journalier).
    - Expose un endpoint `/compliance/check` pour KabaInformal.

---

## 3. Stack Technique & Décisions

- **Backend :** Laravel 11.x (PHP 8.2+).
- **IA/ML :** Whisper (Transcription), Prism/Gemini (Extraction de règles).
- **Ops :** Temporal (Workflows multi-étapes USSD/SMS).
- **Canaux :** Africa's Talking (USSD/SMS), Vonage/Meta (WhatsApp).

---

## 4. Stratégie de Développement

- **TDD :** Tests fonctionnels pour chaque transaction USSD (mocking des gateways).
- **Conformité "Real-time" :** Le Service A ne persiste rien sans le `PASS` du Service B.
- **Commentaires :** Style "Lead Developer" (français professionnel, pragmatique).

---

## 5. Schéma de Données (Aperçu)

- **Marchands :** Nom, Numero_Tel (ID Unique), Langue, Ville (Adjamé, Treichville, etc.), Store_ID.
- **Inventaire :** Product_ID, Nom, Quantité, Prix_Unitaire.
- **Règles_Compliance :** Country_Code, Rule_Key, Rule_Value, Active_Until.
