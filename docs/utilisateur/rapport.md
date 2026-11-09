---
title: Le mail et les rapports
parent: Guide utilisateur
nav_order: 1
---

# Le mail et les rapports

## Ce que reçoit le client

Un mail, à l'adresse choisie par l'administrateur pour son entité, avec en pièce jointe un fichier ZIP :
**un rapport PDF par ticket** résolu ou clos sur la période. Le texte du mail vient d'un modèle de notification de GLPI
(par défaut *Rapport automatique PDF*) ; il rappelle la période couverte, « du … au … ».

Aucun mail ne part quand il n'y a aucun ticket sur la période.

## Quels tickets partent

Un ticket part dans l'envoi s'il remplit **toutes** ces conditions :

| Condition | Détail |
|---|---|
| Entité | Le ticket est dans l'entité de la configuration ou, si l'administrateur a coché *Sous-entités*, dans une de ses sous-entités, à tous les niveaux. |
| Période | Il a été **résolu ou clos depuis le dernier envoi réussi**. Le tout premier envoi couvre le mois écoulé. |
| Corbeille | Il n'est pas dans la corbeille. |

Un ticket résolu puis clos sur deux périodes différentes part deux fois : une fois à sa résolution, une fois à sa
clôture.

## Ce que contient un rapport

![Un rapport d'intervention envoyé automatiquement](../images/rapport.png)

| Partie | Contenu |
|---|---|
| En-tête | Le logo réglé dans le plugin RP, le titre *Rapport d'intervention*, la date d'édition. |
| N° du ticket | Le numéro, avec un lien vers le ticket dans GLPI. |
| Client | Société, adresse, ville, téléphone, e-mail : ceux saisis dans le plugin RP pour ce ticket s'il y en a, sinon ceux de la fiche de l'entité. Une information manquante s'affiche « - ». |
| Description de la demande | Le titre du ticket. |
| Description du problème | La description du ticket, avec ses images ; si l'administrateur l'a activée. |
| Tâche(s) | Chaque tâche : son texte, sa date, son auteur, son temps d'intervention ; ses images si l'option est active. Les tâches **privées** ne paraissent que si l'administrateur l'a demandé. |
| Suivi(s) | Chaque suivi : son texte, sa date, son auteur ; ses images si l'option est active. Les suivis **privés** ne paraissent que si l'administrateur l'a demandé. |
| Totaux | Temps d'intervention total ; temps de trajet total, avec le plugin RT et si l'option est active. |

Seules les images **JPEG, PNG et GIF** figurent dans le rapport. Les autres pièces jointes (PDF, documents Word,
images WebP…) n'y sont pas : elles restent dans le ticket.

## Ce que vous pouvez faire, côté technicien

- **Une information interne** (mot de passe, remarque sur le client) va dans une tâche ou un suivi **privé** : avec les
  réglages par défaut, il ne part pas chez le client.
- **Une capture d'écran utile au client** se joint à la tâche ou au suivi : elle figure dans le rapport si l'option
  des images est active.
- **Le temps d'intervention** se saisit dans la durée de chaque tâche : c'est lui qui fait le total du rapport.
