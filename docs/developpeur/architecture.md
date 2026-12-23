---
title: Architecture
parent: Documentation développeur
nav_order: 1
---

# Architecture

## Les fichiers

| Fichier | Rôle |
|---|---|
| `setup.php` | Version, bornes GLPI, crochets (`plugin_init_rpauto`), prérequis (plugin RP actif). |
| `hook.php` | Installation (dossier des PDF, tables, modèle de mail, droit du profil courant, action automatique) et désinstallation. |
| `install/sql/empty-1.0.0.sql` | Les trois tables. |
| `inc/survey.class.php` | `PluginRpautoSurvey` : une configuration d'envoi (formulaire, options de recherche, une seule active par entité) ; modèle de mail (`mailTemplate()`, `mailDefs()`, `installTemplates()`). |
| `inc/mailtemplate.class.php` | `PluginRpautoMailtemplate` : présentation du mail, suivi des modèles (à jour, livré avant, modifié), carte **Modèles de mails**, images intégrées au mail. |
| `front/survey.php`, `front/survey.form.php` | La liste (et la carte **Modèles de mails**) et le formulaire ; l'ajout enregistre aussi l'adresse dans `glpi_plugin_rpauto_surveysuser`. |
| `inc/reminder.class.php` | `PluginRpautoReminder` : l'action automatique `RpautoMail` (sélection, PDF, ZIP, document, mail). |
| `inc/profile.class.php` | Droit `plugin_rpauto`, onglet *Rapports automatiques* des profils. |
| `inc/menu.class.php` | Entrée **Administration → Rapports automatiques par mail**. |
| `fpdf/` | FPDF 1.84 et `html2pdf.php`. |

## Crochets GLPI

| Crochet | Effet |
|---|---|
| `menu_toadd` (`admin`) | L'entrée de menu, ajoutée si l'utilisateur a le droit en lecture. |
| `config_page` | Lien *Configurer* de la liste des plugins, vers la liste des configurations. |
| `change_profile` | Recharge le droit du plugin dans la session. |
| `CronTask::register` (à l'installation) | L'action `RpautoMail`, une fois par jour (`DAY_TIMESTAMP`). |

## Le déroulé d'un envoi

```mermaid
sequenceDiagram
    participant C as Cron de GLPI
    participant R as PluginRpautoReminder::cronRpautoMail()
    participant D as Base GLPI
    participant F as FPDF / ZipArchive
    participant M as GLPIMailer
    C->>R: passage
    R->>D: configurations actives (glpi_plugin_rpauto_surveys)
    loop chaque configuration
        R->>D: début de période = send_to du dernier envoi (sinon il y a un mois)
        R->>D: tickets non supprimés de l'entité (et de getSonsOf si Sous-entités),<br/>résolus ou clos sur la période
        loop chaque ticket (try/catch : un échec est noté dans rpauto.log)
            R->>D: client (rp_dataclient ou entité), tâches, suivis du ticket, images
            R->>F: PDF dans files/_plugins/rp/rapports_auto/
        end
        R->>F: ZIP dans files/_plugins/rp/rapportsMass/
        R->>D: Document « Rapport PDF : Export massif » + pluginRpFixDocumentFile()
        R->>M: mail (modèle de notification, balises de dates, ZIP joint)
        alt mail parti
            R->>D: glpi_plugin_rpauto_send : send_from = début, send_to = heure du passage
        else échec
            R->>D: rien : la même période repart au passage suivant
        end
    end
    R-->>C: 1 si des rapports ont été produits, sinon 0 (et le volume)
```

Points à garder en tête :

- **Code de retour.** GLPI 12 compte un passage sans code de retour comme une erreur et met l'action *En erreur* au
  cinquième (`CronTask::MAX_ERROR_COUNT`) : `cronRpautoMail()` renvoie toujours 1 ou 0.
- **Période.** Elle part de `send_to`, la fin du dernier envoi réussi, et `send_to` reçoit l'heure de la requête des
  tickets (`$CurrentDate`), pas l'heure de fin de l'envoi : aucun ticket résolu pendant la génération n'est perdu.
- **Entités.** La liste d'entités est construite par `DbUtils::getSonsOf()` (tous les niveaux) et passée en `IN (…)`.
- **Suivis.** `glpi_itilfollowups` sert aussi aux problèmes et aux changements : la requête filtre
  `itemtype = 'Ticket'`.
- **Images.** FPDF ne lit que JPEG, PNG et GIF : le type est pris dans `getimagesize()` et passé à `Image()` ; les
  autres pièces jointes sont ignorées.
- **Mail.** `GLPIMailer` est utilisé par son API Symfony (`getEmail()`, `subject()`, `html()`, `text()`,
  `getError()`) ; les propriétés héritées de PHPMailer sont dépréciées. L'envoi est direct : les images du modèle sont
  intégrées au mail par `PluginRpautoMailtemplate::embedImages()`.
- **Modèle de mail.** Reconnu par son commentaire (`Created by the plugin RPAUTO`) et son nom, ou parce qu'une configuration
  l'utilise. À la mise à jour, s'il est encore dans un texte livré avant (empreintes `previous` de `mailTemplate()`), il
  reçoit le texte actuel, sur place ; sinon il est gardé. Quand le texte change, ajoutez l'empreinte de l'ancien à
  `previous` (`PluginRpautoMailtemplate::fingerprint()`).
- **Fonctions internes.** `ClearHtmlAuto()`, `ClearSpaceAuto()` et `exportZIP()` sont déclarées dans la méthode,
  gardées par `function_exists()` pour qu'un second passage dans le même processus ne s'arrête pas.

## Tables

| Table | Contenu |
|---|---|
| `glpi_plugin_rpauto_surveys` | Une configuration : `entities_id`, `is_recursive` (sous-entités), `is_active`, `gabarit` (modèle de notification), `name`, `comment`, options du PDF (`tasks_private`, `tasks_img`, `suivis_private`, `suivis_img`, `ticket_desc`, `route_time`). |
| `glpi_plugin_rpauto_surveysuser` | L'adresse de destination (`alternative_email`) d'une configuration (`survey_id`, clé étrangère en cascade). |
| `glpi_plugin_rpauto_send` | La dernière période envoyée avec succès : `send_from`, `send_to` (une ligne par configuration, clé étrangère en cascade). |

Droit : `plugin_rpauto`, droits standard de GLPI (lecture, création, mise à jour, suppression).
