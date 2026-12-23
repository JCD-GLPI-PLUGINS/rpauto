---
title: Installation et mise à jour
parent: Guide administrateur
nav_order: 1
---

# Installation et mise à jour

## Prérequis

| Composant | GLPI 11 (branche `GLPI_11`) | GLPI 12 (branche `GLPI_12`) |
|---|---|---|
| GLPI | 11.0.x | 12.0.x |
| Version du plugin | 1.2.3 | 1.2.3 |
| PHP | 8.2 ou plus | 8.3 ou plus |
| Plugin **RP** | installé et activé, série GLPI 11 | installé et activé, série GLPI 12 |

RP Auto refuse de s'installer tant que RP n'est pas actif : il en reprend le logo, les coordonnées client saisies sur
les tickets et le dossier de rangement des rapports. Le plugin **RT** est facultatif : avec lui, les rapports peuvent
afficher le temps de trajet.

GLPI doit savoir **envoyer des mails** : RP Auto utilise la configuration de **Configuration → Notifications →
Configuration des suivis par courriels** (mode d'envoi, serveur SMTP, adresse et nom de l'expéditeur, signature). Il
envoie directement, sans passer par la file d'attente des notifications.

Pour que le lien du numéro de ticket dans les rapports mène au bon endroit, renseignez l'**URL de l'application** dans
**Configuration → Générale**.

## Installer

1. Téléchargez l'archive de la version qui correspond à votre GLPI, depuis les
   releases du dépôt.
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `rpauto`.
3. **Configuration → Plugins** : **Installer**, puis **Activer** le plugin **RP Auto**.

L'installation crée :

| Élément | Détail |
|---|---|
| Trois tables | Les configurations, leur adresse de destination, la trace du dernier envoi de chacune. |
| Le modèle de notification *Rapport automatique PDF* | Le texte du mail, modifiable (voir [Configuration](configuration.md)). |
| Le droit *Rapports automatiques* | Donné en entier au profil de la personne qui installe. |
| L'action automatique *RpautoMail* | Une fois par jour (voir [Action automatique](action-automatique.md)). |
| Le dossier `files/_plugins/rp/rapports_auto` | Où sont écrits les PDF. |

## Mettre à jour

1. Remplacez le dossier `plugins/rpauto` par celui de la nouvelle version.
2. **Configuration → Plugins** : cliquez sur **Mettre à jour** en face du plugin, puis **Activer** si GLPI le demande.

En ligne de commande : `php bin/console plugin:install rpauto --force`, puis
`php bin/console plugin:activate rpauto` (en tant qu'utilisateur du serveur web).

Les configurations, les droits et la trace des envois sont conservés : le premier envoi après la mise à jour reprend
là où le précédent s'était arrêté.

La mise à jour vers 1.2.3 donne le nouveau texte au modèle *Rapport automatique PDF* **s'il n'a jamais été modifié**. Un
modèle modifié est gardé (voir [Le texte du mail](configuration.md#le-texte-du-mail)).

## Désinstaller

**Configuration → Plugins** : **Désactiver**, puis **Désinstaller**. Les tables, le droit, le modèle de notification
et l'action automatique sont supprimés. Les PDF et ZIP déjà produits restent dans `files/_plugins/rp/`, et les
documents GLPI *Rapport PDF : Export massif* restent dans GLPI.
