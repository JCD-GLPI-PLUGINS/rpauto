---
title: Documentation développeur
nav_order: 4
has_children: true
permalink: /developpeur/
---

# Documentation développeur

Pour qui reprend le code du plugin. Clé technique : `rpauto` (dossier, tables, droit `plugin_rpauto`) ; nom affiché :
« RP Auto » dans la liste des plugins, « Rapports automatiques par mail » dans le menu. Les classes gardent des noms
historiques : `PluginRpautoSurvey` est une configuration d'envoi, `PluginRpautoReminder` porte l'action automatique.

| Page | Contenu |
|---|---|
| [Architecture](architecture.md) | Fichiers, classes, crochets GLPI, déroulé d'un envoi (schéma), tables |
| [Tests et CI](tests.md) | Ce que vérifie la CI, le test des règles, publier une version |

## Trois branches, trois versions de GLPI

| Branche | GLPI | Version | Particularités |
|---|---|---|---|
| `GLPI_10` | 10.0.x | 1.1.0 | Figée : plus de correctifs. |
| `GLPI_11` | 11.0.x | 1.2.x | Branche par défaut ; ce site est publié depuis son dossier `docs/`. Jeton CSRF propre au formulaire (`plugin_rpauto_survey_csrf_token`), contrôlé par `pluginRpautoSurveyCheckCSRF()`. |
| `GLPI_12` | 12.0.x | 1.3.x | Propriétés typées (`$rightname`, `$dohistory`), pas d'`include` de `inc/includes.php` ni de jeton CSRF (contrôle d'origine du noyau), adresses du plugin calculées depuis `root_doc`. |

Toute correction se fait sur les **deux** branches `GLPI_11` et `GLPI_12` ; le fichier `inc/reminder.class.php` ne
diffère que par les propriétés typées.

## Dépendances

| Plugin | Rôle |
|---|---|
| **RP** (obligatoire) | `PluginRpConfig` (logo et marges de l'en-tête), table `glpi_plugin_rp_dataclient` (coordonnées client du ticket), dossiers `files/_plugins/rp/`, `pluginRpFixDocumentFile()` (fichier du document GLPI du ZIP). |
| **RT** (facultatif) | Table `glpi_plugin_rt_tickets` : temps de trajet, lu seulement si RT est actif. |
| FPDF 1.84 | Embarquée dans `fpdf/` (avec `html2pdf.php`). |
