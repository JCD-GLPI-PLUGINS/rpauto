# RP Auto

[![Documentation](https://img.shields.io/badge/documentation-en%20ligne-1f6feb?style=for-the-badge)](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/index.md) ![GLPI](https://img.shields.io/badge/GLPI-10%20%7C%2011%20%7C%2012-0e8a16) ![Licence](https://img.shields.io/badge/licence-GPL%20v2%2B-6e7781)

> 📖 **Documentation complète : [lire la documentation](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/index.md)**
>
> Guide utilisateur pas à pas, guide administrateur et documentation développeur, avec des captures.

RP Auto (*rpauto*) est un plugin pour GLPI qui **envoie automatiquement les rapports d'intervention par mail**, entité par entité : chaque client reçoit, à intervalle régulier, un fichier ZIP avec un rapport PDF par ticket résolu ou clos depuis le dernier envoi. Il complète le plugin **RP** (rapports d'intervention), dont il reprend le logo et les coordonnées du client.

![Une configuration d'envoi automatique](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/images/configuration.png)

## Ce que fait le plugin

- **Une configuration par entité** : adresse de destination, modèle du mail, sous-entités comprises ou non.
- **Contenu du rapport au choix** : tâches et suivis privés, images, description du ticket, temps de trajet (plugin RT).
- **Envoi automatique** par l'action `RpautoMail`, tous les jours par défaut : un ZIP par entité, rangé aussi dans les documents GLPI.
- **Période sans trou ni doublon** : chaque envoi part de la fin du précédent ; un mail en échec repart au passage suivant.
- **Texte du mail** dans un modèle de notification GLPI, avec les dates de la période.

## Versions

| GLPI | Branche | Version du plugin | Téléchargement |
|---|---|---|---|
| 12.0.x | [`GLPI_12`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_12) | 1.3.0 | [rpauto-GLPI_12-1.3.0](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/releases/tag/rpauto-GLPI_12-1.3.0) |
| 11.0 à 11.2 | [`GLPI_11`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11) | 1.2.2 | [rpauto-GLPI_11-1.2.2](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/releases/tag/rpauto-GLPI_11-1.2.2) |
| 10.0 à 11.0 | [`GLPI_10`](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_10) | 1.1.0 (figée) | [rpauto-1.1.0](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/releases/tag/rpauto-1.1.0) |

Prenez la version qui correspond à votre GLPI : une version prévue pour une série de GLPI ne s'installe pas sur une autre.
La version pour GLPI 10 est figée : elle ne reçoit plus de correctifs. Seules les versions pour GLPI 11 et GLPI 12 évoluent.

## Prérequis

- GLPI : la série indiquée dans le tableau des versions, avec la version de PHP qu'elle demande.
- Le plugin **RP**, installé et activé, dans la version de la même série de GLPI.
- L'envoi des mails configuré dans GLPI, et le cron de GLPI en service.
- Facultatif : le plugin **RT**, pour le temps de trajet dans les rapports.

## Installation

1. Téléchargez l'archive de la version qui correspond à votre GLPI (tableau ci-dessus).
2. Décompressez-la dans le dossier `plugins` de GLPI : le dossier doit s'appeler `rpauto`.
3. Dans GLPI, ouvrez **Configuration > Plugins**, cliquez sur **Installer**, puis sur **Activer**.

Pour une mise à jour, les droits et les réglages, suivez le [guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/administrateur/index.md).

## Documentation

- [Guide utilisateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/utilisateur/index.md) : ce que reçoit le client, contenu d'un rapport, pourquoi un ticket part ou non
- [Guide administrateur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/administrateur/index.md) : installation, droits, configurations par entité, texte du mail, action automatique, dépannage
- [Documentation développeur](https://jcd-forgejo.francecentral.cloudapp.azure.com/GLPI_PLUGIN_JORIS/rpauto/src/branch/GLPI_11/docs/developpeur/index.md) : architecture, déroulé d'un envoi, données, tests

## Licence

Distribué sous licence GNU GPL v2 ou ultérieure, comme l'indiquent les en-têtes des fichiers. © JCD Groupe — Joris Reinert. Le texte complet est dans le fichier [LICENSE](LICENSE).
