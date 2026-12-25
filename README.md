# VeilleHub

Chaque matin à 9 h 15, un apprenant présente une veille à sa classe. VeilleHub permet à l’équipe pédagogique de proposer des sujets, de planifier les passages et de retrouver les notes et les retours au même endroit.

Le tableau de bord aide le formateur à préparer les prochains passages en repérant les sujets encore disponibles et les apprenants sans présentation.

![Tableau de bord de VeilleHub](captures/statistiques.png)

[Installation](#installation) · [Modèle de données](#modèle-de-données) · [Captures](#captures) · [Vérifications](#vérifications)

## Fonctionnalités

| Espace | Actions du formateur |
| --- | --- |
| [Sujets](sujets/index.php) | Consulter les sujets et leurs auteurs, ajouter un sujet, le modifier ou le supprimer si aucune présentation ne lui est associée. |
| [Apprenants](apprenants/index.php) | Inscrire un apprenant, consulter sa classe, modifier ses coordonnées ou supprimer sa fiche. |
| [Présentations](presentations/index.php) | Planifier un passage, consulter les présentations de la plus récente à la plus ancienne, attribuer une note sur 20, saisir un commentaire ou supprimer un passage. |
| [Statistiques](index.php) | Suivre les effectifs, les sujets, les présentations et la moyenne générale. Consulter les moyennes par sujet, les trois meilleurs apprenants et le nombre de passages par catégorie. |

## Installation

Le projet utilise **PHP 8 procédural** avec **PDO MySQL** sur la machine hôte et **MySQL 8** dans Docker. Le kit fourni par YouCode sert de base à l’interface HTML/CSS.

Les commandes ci-dessous s’exécutent dans **Git Bash** sous Windows ou dans un terminal Bash sous Linux ou macOS. Installer Git, PHP 8 avec `pdo_mysql` et Docker, puis démarrer Docker.

### 1. Récupérer le projet

```bash
git clone https://github.com/Anassaouji/VeilleHub.git
cd VeilleHub
php -v
php -m | grep -i pdo_mysql
docker version
```

### 2. Démarrer MySQL

Pour une première installation locale, créer le conteneur et son volume de données.

```bash
docker run -d --name veillehub-db \
  -p 127.0.0.1:3306:3306 \
  -e MYSQL_ROOT_PASSWORD=root \
  -v veillehub-data:/var/lib/mysql \
  mysql:8.0
```

Si le conteneur existe déjà et qu’il est arrêté, utiliser `docker start veillehub-db`. Attendre que le journal indique que MySQL accepte les connexions sur le port 3306.

```bash
docker logs --tail 30 veillehub-db
```

[config/database.php](config/database.php) centralise la connexion PDO à la base `veillehub` en `utf8mb4`, avec les exceptions activées et les résultats sous forme de tableaux associatifs. Les identifiants de démonstration sont `root` / `root`. Réserver cette configuration à un environnement local.

**Port 3306 déjà occupé ?** Utiliser `127.0.0.1:3308:3306` dans la commande Docker et remplacer `host=localhost;port=3306` par `host=127.0.0.1;port=3308` dans le DSN de PDO. Sous Linux ou macOS, utiliser également `127.0.0.1` si PHP tente une connexion par socket.

### 3. Initialiser la base

Choisir **une seule** des deux méthodes. Exécuter les commandes depuis la racine du dépôt.

#### Méthode A — Reproduire le jeu de démonstration

Sur une base vierge, créer les tables avec [schema.sql](database/schema.sql), puis charger [seed.sql](database/seed.sql) une seule fois.

```bash
docker exec -i veillehub-db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' < database/schema.sql
docker exec -i veillehub-db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' < database/seed.sql
```

#### Méthode B — Restaurer l’export complet

[veillehub.sql](database/veillehub.sql) contient la structure et les données au moment de l’export. Les résultats peuvent différer du jeu de démonstration.

> **Attention** — Cet import supprime et recrée les quatre tables de VeilleHub. Sauvegarder toute donnée à conserver avant de le lancer.

```bash
docker exec -i veillehub-db sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD"' < database/veillehub.sql
```

### 4. Lancer l’application

```bash
php -S localhost:8000
```

Ouvrir [http://localhost:8000](http://localhost:8000). Pour une session ultérieure, redémarrer le conteneur si nécessaire et relancer le serveur PHP. Le volume Docker conserve les données entre les sessions.

## Modèle de données

![Diagramme entité-relation des quatre tables](captures/ERD.png)

Un formateur peut proposer plusieurs sujets. Chaque sujet dépend d’un seul formateur. La table `presentations` relie les apprenants aux sujets et conserve la date, la note et le feedback de chaque passage.

| Règle métier | Contrainte MySQL |
| --- | --- |
| Un apprenant ne présente jamais deux fois le même sujet. | `UNIQUE (apprenant_id, sujet_id)` |
| La suppression d’un apprenant entraîne celle de ses présentations. | `ON DELETE CASCADE` |
| Un sujet lié à une présentation ne peut pas être supprimé. | `ON DELETE RESTRICT` |
| Une note reste vide avant l’évaluation. Une note de zéro est valide. | `DECIMAL(4,2)` nullable et `CHECK` entre 0 et 20 |
| La difficulté va de 1 à 3. | `CHECK (difficulte BETWEEN 1 AND 3)` |
| Chaque adresse e-mail est unique dans sa table. | `NOT NULL` et `UNIQUE` dans `apprenants` et `formateurs` |

Les sujets sont classés en cinq catégories — `front`, `back`, `bdd`, `outils` et `soft_skills`. La date de création prend par défaut la date du jour et la classe prend la valeur `A1`.

## Vérifications

Après une installation avec la **méthode A**, le tableau de bord doit afficher les valeurs suivantes avant toute modification.

| Indicateur | Valeur attendue |
| --- | ---: |
| Apprenants | 12 |
| Sujets | 10 |
| Présentations | 15 |
| Moyenne générale des 12 présentations notées | 15,96 / 20 |
| Sujets sans présentation | 2 |
| Apprenants sans présentation | 1 |

Le jeu de données contient aussi 3 formateurs et 3 présentations sans note. Le classement repose sur la moyenne de chaque apprenant. Les notes `NULL` sont exclues du calcul.

### Scénarios de test manuel

- Essayer de supprimer **JavaScript DOM**. La suppression doit être refusée et le sujet doit rester visible.
- Inscrire un apprenant avec une adresse déjà utilisée. Vérifier que le formulaire signale le doublon.
- Planifier une présentation pour un nouvel apprenant, puis tenter de lui attribuer le même sujet une seconde fois. Vérifier qu’un seul passage est enregistré.
- Attribuer une note et un feedback, puis vérifier la mise à jour de la moyenne du sujet.
- Supprimer l’apprenant de test et vérifier que ses présentations disparaissent aussi.

## Captures

| Sujets | Apprenants | Présentations |
| --- | --- | --- |
| [![Liste des sujets](captures/sujets.png)](captures/sujets.png) | [![Liste des apprenants](captures/apprenants.png)](captures/apprenants.png) | [![Liste des présentations](captures/presentations.png)](captures/presentations.png) |
| [Ajouter un sujet](captures/ajouter-sujet.png) | [Inscrire un apprenant](captures/ajouter-apprenant.png) | [Planifier un passage](captures/planifier-presentation.png) |
| [Modifier un sujet](captures/modifier-sujet.png) | [Modifier un apprenant](captures/modifier-apprenant.png) | [Noter une présentation](captures/noter-presentation.png) |

## Sauvegarde

Pour actualiser l’export après des modifications, générer un fichier temporaire puis remplacer l’ancien export uniquement si la commande réussit.

```bash
docker exec veillehub-db sh -c 'mysqldump -uroot -p"$MYSQL_ROOT_PASSWORD" --single-transaction --databases veillehub' > database/veillehub.tmp.sql &&
  mv database/veillehub.tmp.sql database/veillehub.sql
```

## Périmètre du projet

Projet individuel réalisé à **YouCode** dans le cadre du brief de développement back-end PHP et SQL. Le dépôt est destiné à une démonstration locale. Avant une mise en ligne, compléter les requêtes préparées du module Sujets, la validation des formulaires et l’échappement des données affichées.

**Auteur** — [Anass Aouji](https://github.com/Anassaouji)

