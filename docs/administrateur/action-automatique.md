---
title: L'action automatique et la période
parent: Guide administrateur
nav_order: 3
---

# L'action automatique et la période

## L'action RpautoMail

**Configuration → Actions automatiques → RpautoMail** : c'est elle qui produit et envoie les rapports. Par défaut,
elle passe **tous les jours**, dans le mode d'exécution réglé pour GLPI (cron du serveur conseillé).

![L'action automatique RpautoMail](../images/action_automatique.png)

| Réglage | Conseil |
|---|---|
| **Fréquence d'exécution** | *Tous les jours* donne au plus un mail par jour, aux clients qui ont des tickets résolus ou clos depuis le passage précédent. Pour un relevé hebdomadaire ou mensuel, choisissez *Toutes les semaines* ou *Tous les mois* : la période s'allonge d'elle-même. |
| **Plage horaire d'exécution** | Par exemple 6 → 8 pour un envoi tôt le matin. |
| **Exécuter** | Lance un passage tout de suite, utile pour un essai. |

Les onglets **Journaux** et **Statistiques** montrent chaque passage et le nombre de rapports produits.

## La période d'un envoi

Pour chaque configuration active, un passage prend les tickets **résolus ou clos depuis le dernier envoi réussi**,
jusqu'à l'heure du passage. Le tout premier envoi d'une configuration remonte d'**un mois**.

```mermaid
flowchart LR
    A["Dernier envoi réussi<br/>(lundi 7 h)"] -->|"tickets résolus ou clos<br/>sur cette période"| B["Passage<br/>(mardi 7 h)"]
    B --> C{"Mail parti ?"}
    C -->|oui| D["La période suivante<br/>part de mardi 7 h"]
    C -->|non| E["La période suivante<br/>part toujours de lundi 7 h :<br/>rien n'est perdu"]
```

Un mail qui n'a pas pu partir (serveur de mail injoignable, adresse refusée) ne fait donc pas perdre de tickets : ils
partent au passage suivant, avec les nouveaux.

## Ce que produit un passage

| Où | Quoi |
|---|---|
| `files/_plugins/rp/rapports_auto/` | Un PDF par ticket : `AAAAMMJJ-HHMMSS_RA_Ticket_<n°>.pdf`. |
| `files/_plugins/rp/rapportsMass/` | Le ZIP de chaque configuration : `RapportPDF_<n>_Export-AAAAMMJJ-HHMMSS.zip`. |
| Gestion → Documents | Un document *Rapport PDF : Export massif du …* dans l'entité de la configuration, qui permet de retélécharger le ZIP. |
| Le mail | Le ZIP en pièce jointe (au-delà de 15 Mo, le mail part sans pièce jointe et son objet commence par *Fichier trop lourd, non joint*). |

Les fichiers ne sont jamais effacés par le plugin : prévoyez un nettoyage de ces deux dossiers dans vos tâches de
maintenance si le volume grossit.
