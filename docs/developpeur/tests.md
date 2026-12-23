---
title: Tests et CI
parent: Documentation développeur
nav_order: 2
---

# Tests et CI

Le workflow `.github/workflows/ci.yml` tourne à chaque poussée sur la branche (`GLPI_11` ou `GLPI_12`), sur les
demandes de fusion, et à la demande (*workflow_dispatch*).

| Tâche | Ce qu'elle vérifie |
|---|---|
| **Syntaxe** | `php -l` sur chaque fichier, PHP 8.2 à 8.5 (GLPI 11) ou 8.3 à 8.5 (GLPI 12). |
| **Plugins requis** | `.github/ci/plugins-requis.txt` : le plugin RP, cloné depuis sa branche de la même série, installé et activé avant RP Auto. |
| **GLPI — installation** | Vrai GLPI (11.0.12 ou 12.0.1) sur MariaDB, plugin installé et activé. |
| **GLPI — mise à jour** | Même chose en partant de la dernière release de la branche, puis `plugin:install --force`. |
| **Chargement des classes** | `.github/ci/load_classes.php`. |
| **Parcours des pages** | `.github/ci/smoke.py` : pages de GLPI et du plugin ; échoue sur une erreur 500 ou une ligne nouvelle dans `php-errors.log`. |
| **Règles du plugin** | `.github/ci/test_regles.php` (ci-dessous). |

## Le test des règles

Le test monte un petit jeu de données dans la base de la CI : une entité A, sa sous-entité A1, une entité B, des
tickets récents, anciens et dans la corbeille, des pièces jointes (une image PNG nommée `.jpg`, une image WebP, un
texte). Il pointe le serveur de mail de GLPI sur un port fermé : **aucun mail ne peut partir**. Puis il lance
`cronRpautoMail()` et lit ce qui a été produit.

| Règle | Contrôle |
|---|---|
| Sélection | Sous-entités cochées : A et A1 récents seulement ; entité seule : A récent seulement. Jamais les anciens, la corbeille, ni B. |
| Modèle de mail | Neutre (ni logo, ni société, ni image), balises présentes ; ancien texte remplacé sur place, texte modifié gardé. |
| Pièces jointes | Aucun rapport sauté (`rpauto.log`) malgré l'image mal nommée, la WebP et le texte. |
| Envoi | Un ZIP contenant un PDF par ticket ; le document GLPI pointe sur le ZIP ; l'échec du mail est noté dans `mail-error.log` ; la période n'avance pas. |
| Période | Après un envoi réussi simulé, seuls les tickets résolus depuis sa fin repartent. |
| Code de retour | 1 quand des rapports sont produits, 0 sinon. |
| Configuration | Deuxième configuration active sur une entité refusée, sans erreur SQL. |
| Code | Suivis filtrés sur les tickets, plus de `$_SERVER['HTTP_REFERER']`, plus d'API dépréciées (`utf8_decode`, `Sanitizer`, propriétés PHPMailer…), plus de textes fautifs, la désinstallation ne réenregistre plus l'action, lien vers la documentation. |
| PHP | Aucune ligne nouvelle dans `php-errors.log` pendant les passages. |

Le formulaire et un passage réel se vérifient aussi sur le GLPI 12 de test : une configuration fictive pour
MAIRIEEXEMPLE, une adresse en `.invalid`, le serveur de mail pointé sur un port fermé le temps de l'essai, puis
**Exécuter** dans l'action automatique.

## Avant de pousser

- `php -l` sur les fichiers touchés ;
- les fins de ligne : contrôler avec `git ls-files --eol` ;
- appliquer d'abord sur `GLPI_12`, puis sur `GLPI_11`.

## Publier une version

1. Monter `PLUGIN_RPAUTO_VERSION` dans `setup.php`.
2. Si la base change : compléter `plugin_rpauto_install()` sans recréer les tables (le fichier SQL ne sert qu'à une
   installation neuve).
3. Pousser, attendre la CI verte, créer la release (`rpauto-x.y.z_glpi11` et `rpauto-x.y.z_glpi12`, même numéro sur les deux branches).
