---
title: Dépannage
parent: Guide administrateur
nav_order: 4
---

# Dépannage

## Le menu Administration → Rapports automatiques par mail n'apparaît pas

- Le profil n'a pas le droit *Rapports automatiques* en lecture.
- Le plugin est *À mettre à jour* ou désactivé dans **Configuration → Plugins**.
- Le plugin RP a été désactivé : RP Auto en dépend.

## « Erreur : une seule configuration de rapports automatiques par entité »

Une configuration active existe déjà pour cette entité, ou pour une entité parente avec *Sous-entités* coché.
Désactivez l'une des deux, ou modifiez celle qui existe.

## Aucun client ne reçoit rien

1. **Configuration → Actions automatiques → RpautoMail** : le statut doit être *Programmée*. Un statut *En erreur*
   l'arrête (GLPI 12 le pose après cinq passages en échec) : repassez-le à *Programmée*.
2. La date de **dernière exécution** doit avancer chaque jour. Sinon, le cron de GLPI ne tourne pas : vérifiez le
   mode d'exécution et la tâche planifiée du serveur.
3. Cliquez sur **Exécuter** : le message affiché dit si des documents ont été produits et si le mail est parti.

## « Erreur lors de l'envoi du mail : … »

GLPI n'a pas pu remettre le mail. Le détail suit le message et figure dans `files/_log/mail-error.log`. Vérifiez la
configuration des mails de GLPI (**Configuration → Notifications → Configuration des suivis par courriels**), par
exemple avec le bouton d'envoi d'un mail de test. Les tickets de la période partiront au prochain passage réussi.

## « Adresse e-mail destinataire invalide »

L'adresse de la configuration n'est pas une adresse valide (espace, caractère en trop) : corrigez-la dans la
configuration.

## Le mail part avec le texte du plugin, pas avec le mien

La configuration n'a pas de modèle de notification, ou le modèle choisi est vide ou supprimé : le mail part quand même,
avec le texte du plugin. Choisissez votre modèle dans la configuration, ou remplissez sa traduction.

## Un ticket manque dans le ZIP

Voyez d'abord les cas du [guide utilisateur](../utilisateur/questions.md). Si le ticket aurait dû partir, cherchez
son numéro dans `files/_log/rpauto.log` : un rapport qui n'a pas pu être produit y est noté, avec la raison, et les
autres rapports de l'envoi sont partis.

## Journaux

| Fichier | Contenu |
|---|---|
| `files/_log/php-errors.log` | Erreurs PHP de GLPI et des plugins. |
| `files/_log/mail-error.log` | Échecs d'envoi des mails. |
| `files/_log/rpauto.log` | Rapports qui n'ont pas pu être produits. |
| `files/_log/cron.log` | Passages des actions automatiques et messages d'erreur du mode cron. |
