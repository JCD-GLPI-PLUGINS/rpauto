---
title: Questions fréquentes
parent: Guide utilisateur
nav_order: 2
---

# Questions fréquentes

## Mon ticket est résolu, mais le client n'a rien reçu

- L'envoi passe **une fois par jour** : le ticket partira au prochain passage.
- L'entité du ticket n'a pas de configuration active, ou la configuration est sur l'entité parente sans *Sous-entités*.
- Le ticket a été résolu **avant** le dernier envoi réussi : il est déjà parti, ou il n'entrait pas dans la période.
- Le ticket est dans la corbeille.

Dans les trois derniers cas, voyez avec l'administrateur.

## Une de mes tâches n'apparaît pas dans le rapport

La tâche est **privée** et la configuration de l'entité n'affiche pas les tâches privées. C'est voulu : rendez la
tâche publique si le client doit la voir.

## Les images de mes tâches ne sont pas dans le rapport

L'option *Affichage des images des tâches* (ou *des suivis*) est sur **Non** pour cette entité, ou l'image n'est pas
jointe à la tâche elle-même (une image jointe seulement au ticket n'apparaît qu'avec la description).

## Le client a reçu deux fois le même ticket

Le ticket a été résolu sur une période et clos sur la suivante : il part à chacune. Un ticket résolu puis réouvert et
résolu à nouveau part aussi une seconde fois.

## Le nom du client dans le rapport n'est pas le bon

Le rapport reprend les coordonnées saisies dans le plugin RP pour ce ticket, sinon celles de la fiche de l'entité
(**Administration → Entités**). Corrigez la fiche de l'entité, ou les coordonnées RP du ticket : le prochain rapport
en tiendra compte.
