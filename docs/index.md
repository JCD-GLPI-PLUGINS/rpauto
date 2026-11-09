---
title: Accueil
nav_order: 1
permalink: /
---

# RP Auto

RP Auto (*rpauto*) est un plugin pour GLPI qui **envoie automatiquement les rapports d'intervention par mail**, entité
par entité : chaque client reçoit, à intervalle régulier, un fichier ZIP avec un rapport PDF par ticket résolu ou clos
depuis le dernier envoi. Il complète le plugin **RP** (rapports d'intervention), dont il reprend le logo et les
coordonnées du client.

![Une configuration d'envoi automatique](images/configuration.png)

## Par où commencer ?

| Vous êtes… | Lisez | Ce que vous y trouverez |
|---|---|---|
| **Utilisateur** : technicien, ou vous voulez savoir ce que reçoit le client | [Guide utilisateur](utilisateur/index.md) | Le mail, le contenu d'un rapport, pourquoi un ticket part ou non |
| **Administrateur** : vous installez et réglez le plugin | [Guide administrateur](administrateur/index.md) | Installation, droits, configurations par entité, action automatique, dépannage |
| **Développeur** : vous reprenez le code | [Documentation développeur](developpeur/index.md) | Architecture, déroulé d'un envoi, données, tests |

## Le parcours, en une image

```mermaid
flowchart LR
    A["Action automatique<br/>RpautoMail<br/>(tous les jours)"] --> B["Pour chaque<br/>configuration active :<br/>tickets résolus ou clos<br/>depuis le dernier envoi"]
    B --> C["Un PDF<br/>par ticket"]
    C --> D["Un ZIP,<br/>rangé dans les<br/>documents GLPI"]
    D --> E["Mail au client,<br/>ZIP en pièce jointe"]
```

## Versions

| GLPI | Version du plugin | Branche |
|---|---|---|
| GLPI 10.0.x | 1.1.0 (figée) | `GLPI_10` |
| GLPI 11.0.x | 1.2.2 | `GLPI_11` |
| GLPI 12.0.x | 1.3.0 | `GLPI_12` |

Le plugin **RP** doit être installé et activé, dans la version de la même série de GLPI. Les écrans sont les mêmes
sous GLPI 11 et GLPI 12. Les captures de cette documentation viennent d'une instance de test : **toutes les données
sont fictives**.
