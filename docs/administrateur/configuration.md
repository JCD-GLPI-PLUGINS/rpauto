---
title: Configuration des envois
parent: Guide administrateur
nav_order: 2
---

# Configuration des envois

## Qui peut régler les envois

Le droit *Rapports automatiques* se règle dans **Administration → Profils → (le profil) → onglet Rapports
automatiques** : **Lecture** pour voir la liste ; **Créer**, **Mettre à jour** et **Supprimer définitivement** pour
gérer les configurations. Avec la lecture, le menu **Administration → Rapports automatiques par mail** apparaît, ainsi que le lien
*Configurer* de la liste des plugins. Les utilisateurs déjà connectés voient le changement après avoir changé de profil
ou s'être reconnectés.

## La liste des configurations

**Administration → Rapports automatiques par mail** : une configuration par entité cliente, avec son nom et son
entité. Le bouton **Ajouter** en crée une.

![La liste des configurations](../images/liste.png)

## Une configuration

![Une configuration](../images/configuration.png)

| Champ | Effet |
|---|---|
| **Nom** | Pour vous repérer dans la liste ; le client ne le voit pas. |
| **Commentaires** | Libre. |
| **Entité** | L'entité dont les tickets partent. |
| **Sous-entités** (case en haut du formulaire) | Cochée : les tickets de toutes les sous-entités partent aussi, à tous les niveaux, dans le même ZIP. |
| **Modèle de notification** | Le texte du mail ; par défaut *Rapport automatique PDF*. |
| **Activé** | **Oui** pour que l'action automatique traite cette configuration. Une configuration désactivée est gardée, sans envoi. |
| **Affichage des tâches privées** / **des suivis privés** | **Non** (conseillé) : seules les tâches et les suivis publics figurent dans les rapports. |
| **Affichage des images des tâches** / **des suivis** | Les images jointes à chaque tâche, à chaque suivi. |
| **Affichage de la description du ticket** | La description et les images jointes au ticket. |
| **Affichage du temps de trajet** | Le total du plugin RT ; le champ n'apparaît que si RT est actif. |
| **E-mail** | L'adresse qui reçoit le mail. Une seule adresse par configuration. |

**Une seule configuration active par entité** : une deuxième est refusée avec le message *Erreur : une seule
configuration de rapports automatiques par entité*. Le contrôle tient compte des configurations des entités parentes
qui couvrent leurs sous-entités. Pour envoyer à deux adresses, utilisez une liste de diffusion, ou une adresse de
redirection chez le client.

L'onglet **Historique** de la configuration garde la trace de ses modifications.

## Le texte du mail

Le modèle *Rapport automatique PDF* se modifie dans **Configuration → Notifications → Modèles de notifications**, comme
tout modèle de GLPI : objet, texte, version HTML. Il est livré sans logo ni nom de société.

L'éditeur est celui de GLPI. Pour **ajouter un logo** : ouvrez le modèle, puis sa traduction, cliquez dans la case vide à
gauche du titre, insérez l'image et réglez sa taille. Le mail l'emporte avec lui : rien à publier sur le web.

La carte **Modèles de mails** (au-dessus de la liste des configurations) dit où en est chaque modèle :

- **À jour** : c'est le texte du plugin ; une mise à jour du plugin le remplacera si ce texte change ;
- **Modifié, texte conservé** : vous l'avez changé, aucune mise à jour n'y touche. **Reprendre le nouveau modèle**
  remplace votre texte par celui du plugin (logo compris), après confirmation.

Gardez le nom *Rapport automatique PDF* : c'est lui que propose une nouvelle configuration.

Deux balises sont remplacées à l'envoi :

| Balise | Remplacée par |
|---|---|
| `##date.old##` | Le début de la période (jour du dernier envoi réussi), par exemple 01/11/2026. |
| `##date.current##` | La fin de la période (jour du passage), par exemple 30/11/2026. |

La traduction prise est celle de la langue de GLPI (celle de la personne qui clique sur **Exécuter**, pour un
passage lancé à la main), sinon la traduction sans langue. La signature des mails
de GLPI (**Configuration → Notifications → Configuration des suivis par courriels**) est ajoutée à la fin.

Vous pouvez créer d'autres modèles (par exemple un par client) et les choisir dans chaque configuration.
