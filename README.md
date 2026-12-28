# API Jeux vidéo

API REST faite avec Symfony 7.4 pour gérer des jeux vidéo et leurs éditeurs.

- **Game** (entité principale) : nom, prix, date de sortie. Chaque jeu a un éditeur.
- **Editeur** : nom, nombre d'employés. Un éditeur a plusieurs jeux.
- **Promotion** (en plus) : un pourcentage de réduction, facultatif sur un jeu.

## Outils nécessaires

- PHP 8.2 ou plus
- Composer
- Symfony CLI
- MySQL 8

## Installation

1. Récupérer le projet et installer les dépendances :

```bash
git clone https://github.com/JasonM0712/B2-projet-Symfony-API.git
cd B2-projet-Symfony-API
composer install
```

2. Créer un fichier `.env.local` à la racine, avec ses propres valeurs :

```
DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/api_jeux?serverVersion=8.0.32&charset=utf8mb4"
API_JETON=un-jeton-au-choix
```

3. Créer la base de données, les tables et les données de départ :

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

4. Lancer le serveur :

```bash
symfony server:start -d --no-tls
```

L'API est disponible sur http://127.0.0.1:8000/api/games.

## Routes

| Méthode | Route | Accès |
|---|---|---|
| GET | `/api/games` | Public |
| GET | `/api/games/{id}` | Public |
| POST | `/api/games` | Jeton |
| PUT | `/api/games/{id}` | Jeton |
| DELETE | `/api/games/{id}` | Jeton |
| GET | `/api/editeurs` | Public |
| GET | `/api/editeurs/{id}/games` | Public |
| GET | `/api/promotions` | Public |
| GET | `/api/promotions/{id}/games` | Public |

## Documentation

La documentation Swagger est sur http://127.0.0.1:8000/api/doc.

## Authentification

Les routes privées demandent le jeton `API_JETON` du fichier `.env.local`, dans cet en-tête :

```
Authorization: Bearer <jeton>
```

Dans Swagger, cliquer sur « Authorize » et saisir le jeton seul, sans le mot « Bearer ».
