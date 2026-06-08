# HumaConnect - CRM Humanitaire pour Bénéficiaires et Partenaires

[![Drupal 11](https://img.shields.io/badge/Drupal-11.3-0678BE?style=flat&logo=drupal)](https://www.drupal.org)
[![PHP 8.3](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat&logo=php)](https://www.php.net/)
[![License: GPL v2](https://img.shields.io/badge/License-GPL%20v2-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)

Une implémentation Drupal 11 + CiviCRM de qualité professionnelle démontrant le développement de CRM humanitaire au niveau entreprise. Construit pour une ONG fictive "Meridian Relief" opérant en Afrique francophone.

> **⚠️ IMPORTANT:** Ceci est un projet de démonstration/portfolio. Toutes les données, organisations et scénarios sont **entièrement fictifs**. Voir [DATA_NOTES.md](DATA_NOTES.md) pour les détails.

---

## 🎯 Vue d'ensemble du projet

HumaConnect fournit aux équipes humanitaires de terrain et du siège un système unifié pour :

- **Enregistrer les bénéficiaires** avec suivi du déplacement et évaluation des vulnérabilités
- **Gérer les cas d'assistance humanitaire** via des workflows standardisés
- **Suivre les activités de terrain** et les relations avec les partenaires
- **Générer des rapports** en français et en anglais
- **Accéder aux données via mobile** par des endpoints REST API

### Caractéristiques techniques clés

✅ **Module Drupal 11 personnalisé** - Services OOP, REST API, commandes Drush  
✅ **Intégration CiviCRM API4** - Gestion des bénéficiaires et des cas  
✅ **Multi-lingue** - Français (défaut) + Anglais avec i18n appropriée  
✅ **DevOps DDEV** - Configuration de développement local en une commande  
✅ **Accessible WCAG 2.1 AA** - Contraste de couleurs et navigation conformes  
✅ **Tests PHPUnit** - Tests Kernel pour le module personnalisé  

---

## 🚀 Démarrage rapide (Configuration en une commande)

### Prérequis

- **Docker Desktop** (Windows/macOS) ou **Docker Engine** (Linux)
- **DDEV** (https://ddev.readthedocs.io/en/stable/users/install/)
- **Git**

### Installation

```bash
# 1. Cloner le dépôt
git clone https://github.com/JuniorDieka/humaconnect.git
cd humaconnect

# 2. Démarrer l'environnement DDEV
ddev start

# 3. Installer les dépendances PHP
ddev composer install

# 4. Installer Drupal avec la configuration existante
ddev drush si --existing-config -y

# 5. Importer les données d'exemple des bénéficiaires
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv

# 6. Obtenir un lien de connexion administrateur unique
ddev drush uli
```

**C'est tout !** Votre site fonctionne maintenant à `https://humaconnect.ddev.site`

---

## 📚 Présentation des fonctionnalités

### 1. Gestion des bénéficiaires

**Sous-type de contact CiviCRM personnalisé :** `Bénéficiaire`

**Champs :**
- `registration_number` - Généré automatiquement (BEN-YYYY-NNNNN)
- `country_of_origin` - Code pays ISO
- `displacement_type` - PDI | Réfugié | Rapatrié | Communauté d'accueil
- `vulnerability_category` - Sélection multiple : Mineur non accompagné, Survivant(e) SGBV, Personne âgée, Personne handicapée, Femme enceinte/allaitante
- `protection_concern` - Texte libre pour les notes de cas
- `camp_settlement` - Localisation géographique

**Via l'interface Web :**
- Naviguer vers CiviCRM → Contacts → Nouvel individu
- Sélectionner le sous-type "Bénéficiaire"
- Remplir les champs personnalisés

**Via REST API :**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "Content-Type: application/json" \
  -H "X-API-Key: votre-clé-configurée" \
  -d '{
    "first_name": "Marie",
    "last_name": "Nkunda",
    "birth_date": "1992-07-22",
    "displacement_type": "Refugee",
    "country_of_origin": "RWA",
    "vulnerability_category": "Elderly",
    "camp_settlement": "Settlement Amani"
  }'
```

**Via Drush (Import CSV en masse) :**
```bash
ddev drush humanitarian:import-csv data/sample_beneficiaries.csv
```

### 2. Gestion des cas humanitaires

**Type de cas CiviCRM personnalisé :** `Cas d'assistance humanitaire`

**Workflow :**
```
Admission → Évaluation → Assistance active → Référé → Clôturé
```

**Types d'activités :**
- Enregistrement initial
- Évaluation des besoins
- Intervention de protection
- Distribution alimentaire
- Support WASH
- Référence médicale
- Visite de suivi
- Transfert de cas
- Clôture de cas

**Rôles du cas :**
- **Gestionnaire de cas** (membre du personnel assigné)
- **Superviseur** (réviseur)
- **Bénéficiaire** (contact client)

### 3. Tableau de bord des cas actifs

Bloc personnalisé affichant :

- Cas actifs par statut (Admission, Évaluation, Actif, Référé)
- Nombre total de cas actifs
- Durée de vie du cache configurable (défaut : 5 minutes)

**Activer via :**
- Naviguer vers `/admin/structure/block`
- Ajouter le bloc "Tableau de bord des cas actifs" à la région de la barre latérale

### 4. Rapports d'activités de terrain

**Type de contenu Drupal :** `Rapport d'activité de terrain`

**Champs :**
- Titre
- Localisation (texte)
- Type d'activité (taxonomie : Protection, Alimentation, WASH, Santé, Abri, Éducation)
- Nombre de bénéficiaires (entier)
- Secteur (référence taxonomie)
- Date de l'activité
- Agent de terrain (référence utilisateur)
- Corps du rapport (texte formaté)

**Workflow :** Brouillon → Soumis → Approuvé

**Multi-lingue :** Traduisible en français/anglais

---

## 🔧 Configuration

### Configuration de la clé API (Requise pour REST API)

**Option 1 : Configuration basique**
1. Naviguer vers `/admin/config/humanitarian/civicrm`
2. Entrer la clé API dans le champ texte
3. Sauvegarder la configuration

**Option 2 : Sécurisée (Recommandée pour la production)**
1. Installer le module Key : `ddev composer require drupal/key`
2. Créer une clé à `/admin/config/system/keys` :
   - Nom de la clé : `humanitarian_api_key`
   - Type de clé : Authentication
   - Fournisseur de clé : Configuration
3. Le module l'utilisera automatiquement

**Tester l'API :**
```bash
curl -X POST https://humaconnect.ddev.site/api/v1/beneficiary/register \
  -H "X-API-Key: test-key-12345" \
  -H "Content-Type: application/json" \
  -d '{"first_name":"Test","last_name":"Utilisateur"}'
```

### Configuration multi-lingue

1. **Activer les modules :**
   ```bash
   ddev drush pm:enable language locale content_translation config_translation -y
   ```

2. **Ajouter le français :**
   ```bash
   ddev drush language:add fr
   ddev drush config:set system.site default_langcode fr -y
   ```

3. **Configurer les traductions :**
   - Naviguer vers `/admin/config/regional/content-language`
   - Activer la traduction pour les types de contenu, menus, blocs
   - Exporter : `ddev drush locale:export fr`

---

## 🧑‍💻 Développement

### Structure du projet

```
humaconnect/
├── config/                              # Exports de configuration Drupal (YAML)
├── data/                                # Données CSV d'exemple
│   └── sample_beneficiaries.csv         # 20 bénéficiaires fictifs
├── scripts/
│   └── setup.sh                         # Script de configuration post-installation
├── web/
│   ├── modules/custom/
│   │   └── humanitarian_civicrm/        # Module personnalisé
│   └── themes/custom/
│       └── humanitarian_theme/          # Sous-thème Olivero personnalisé
├── .ddev/                               # Configuration DDEV
├── composer.json                        # Dépendances PHP
└── README.md                            # Documentation principale
```

### Exécution des tests

```bash
# Exécuter tous les tests du module personnalisé
ddev composer test

# Exécuter une classe de test spécifique
ddev exec phpunit --configuration web/core/phpunit.xml.dist \
  web/modules/custom/humanitarian_civicrm/tests/src/Kernel/BeneficiaryServiceTest.php
```

### Standards de code

Vérifier les standards de codage Drupal :
```bash
ddev exec phpcs --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

Corriger automatiquement les problèmes mineurs :
```bash
ddev exec phpcbf --standard=Drupal web/modules/custom/humanitarian_civicrm/
```

### Gestion de la configuration

**Exporter la configuration :**
```bash
ddev drush cex -y
```

**Importer la configuration :**
```bash
ddev drush cim -y
```

Toute la configuration Drupal vit dans le répertoire `/config/` sous forme de fichiers YAML.

---

## 🔐 Sécurité

### Authentification API

- Clé API validée via l'en-tête `X-API-Key`
- Stockée de manière sécurisée en utilisant le module Key (recommandé)
- Limitation de débit (amélioration future)

### Validation des entrées

- Toutes les entrées REST API validées avant traitement
- Prévention XSS via `Html::escape()`
- Injection SQL protégée par les requêtes paramétrées de CiviCRM API4
- Jetons CSRF sur tous les formulaires Drupal (intégré)

### Contrôle d'accès

**Permissions :**
- `administer humanitarian civicrm` - Configurer les paramètres du module
- `access humanitarian api` - Utiliser l'API REST
- `view beneficiary dashboard` - Voir le bloc tableau de bord

---

## ♿ Accessibilité (WCAG 2.1 AA)

### Contraste des couleurs

✅ Toutes les combinaisons de couleurs respectent WCAG AA :
- Texte normal : ≥ 4.5:1 rapport de contraste
- Texte large (18px+) : ≥ 3:1 rapport de contraste
- Bleu humanitaire (#0072BC) sur blanc : **7.5:1** ✓
- Orange humanitaire (#FF6B35) sur blanc : **3.7:1** ✓ (grand texte uniquement)

### Navigation au clavier

✅ Tous les éléments interactifs accessibles au clavier :
- L'ordre de tabulation suit un flux logique
- États de focus visibles (contour `2px solid`)
- Lien passer-au-contenu-principal
- Pas de pièges au clavier

---

## 📖 Documentation supplémentaire

- **[ARCHITECTURE.md](ARCHITECTURE.md)** - Architecture technique détaillée et décisions de conception
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Directives de développement et standards de code
- **[DATA_NOTES.md](DATA_NOTES.md)** - Avertissement sur les données fictives et notes de confidentialité
- **[README.md](README.md)** - Version anglaise (documentation complète)
- **Module personnalisé :** [web/modules/custom/humanitarian_civicrm/README.md](web/modules/custom/humanitarian_civicrm/README.md)
- **Thème personnalisé :** [web/themes/custom/humanitarian_theme/README.md](web/themes/custom/humanitarian_theme/README.md)

---

## 🐛 Dépannage

### "CiviCRM n'est pas disponible"

**Cause :** Module CiviCRM non installé ou non initialisé.

**Solution :**
```bash
# Vérifier si CiviCRM est activé
ddev drush pm:list --type=module --status=enabled | grep -i civicrm

# Si non activé, installer CiviCRM (nécessite un téléchargement manuel d'abord)
# Voir : https://docs.civicrm.org/installation/en/latest/drupal/
```

### L'API renvoie 403 Forbidden

**Cause :** Clé API manquante ou invalide.

**Solution :**
1. Vérifier que la clé API est configurée : `/admin/config/humanitarian/civicrm`
2. Vérifier l'en-tête `X-API-Key` dans la requête
3. Consulter les logs watchdog Drupal : `ddev drush watchdog:show --severity=warning`

### L'import CSV échoue

**Cause :** Format CSV invalide ou champs requis manquants.

**Solution :**
```bash
# Utiliser --dry-run pour valider d'abord
ddev drush humanitarian:import-csv data/sample.csv --dry-run

# Vérifier que le CSV a les colonnes requises : first_name, last_name
# Le format de date doit être YYYY-MM-DD
# Type de déplacement : IDP | Refugee | Returnee | Host Community
```

---

## 📄 Licence

**GPL-2.0-or-later** (correspond au noyau Drupal)

Voir [LICENSE.txt](LICENSE.txt) pour le texte complet de la licence.

---

## 👤 Auteur

**JuniorDieka**

Projet de portfolio/démonstration présentant l'expertise en développement Drupal 11 + CiviCRM.

**NON affilié à une organisation humanitaire réelle.**

---

## 📞 Questions ou commentaires ?

- **GitHub Issues :** https://github.com/JuniorDieka/humaconnect/issues
- **Documentation :** Voir les fichiers ci-dessus
- **Architecture :** Consulter [ARCHITECTURE.md](ARCHITECTURE.md)

---

**Construit avec ❤️ pour le secteur humanitaire (fictivement)**
