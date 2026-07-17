# TurboTalk 🚗

Blog communautaire dédié à l'automobile : articles, catégories, commentaires et système de likes en temps réel.

## Stack technique

- **Backend** : Symfony 5.4 (PHP 8.1), architecture MVC
- **Base de données** : MySQL 8 (relationnel) via Doctrine ORM
- **NoSQL** : Redis (stockage des likes, via une interface `LikeStoreInterface` découplée de l'implémentation Predis)
- **API** : REST sécurisée par JWT (`lexik/jwt-authentication-bundle`)
- **Frontend** : Twig + Bootstrap 5
- **Upload d'images** : VichUploaderBundle
- **Tests** : PHPUnit (unitaires + fonctionnels)
- **Conteneurisation** : Docker (app + MySQL + Redis)
- **CI/CD** : Jenkins (build automatique + déploiement à chaque push sur `main`)

## Fonctionnalités

- Visiteurs : consultation des articles/catégories, recherche, inscription, connexion, mot de passe oublié
- Utilisateurs inscrits : écriture d'articles (avec photo), like (Redis), commentaires, suppression de son propre contenu
- Administrateurs : gestion des articles/catégories/commentaires/utilisateurs
- API REST (JWT) : CRUD sur les catégories, lecture pour tout utilisateur authentifié, écriture réservée aux admins

## Installation en local (sans Docker)

Prérequis : PHP 8.1+, Composer, MySQL, Redis (ou [Memurai](https://www.memurai.com/) sur Windows).

```bash
composer install
php bin/console lexik:jwt:generate-keypair
```

Configurer `.env.local` avec vos identifiants réels (base de données, mailer, `JWT_PASSPHRASE`...).

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
symfony serve
```

Le site est alors accessible sur `http://127.0.0.1:8000`.

## Installation avec Docker

```bash
docker compose up --build
```

Ça démarre 3 conteneurs (app, MySQL, Redis) et applique automatiquement les migrations au démarrage (voir `docker/entrypoint.sh`). Le site est accessible sur `http://localhost:8000`.

## Lancer les tests

```bash
php bin/console doctrine:database:create --env=test
php bin/console doctrine:migrations:migrate --env=test
php bin/phpunit
```

## Utiliser l'API REST

```bash
# Obtenir un token JWT
curl -X POST http://127.0.0.1:8000/api/login_check \
  -H "Content-Type: application/json" \
  -d '{"email":"votre@email.com","password":"votremotdepasse"}'

# Utiliser le token
curl http://127.0.0.1:8000/api/categories \
  -H "Authorization: Bearer <token>"
```

## Déploiement (CI/CD)

Le déploiement est entièrement automatisé via Jenkins (voir `Jenkinsfile`) :

1. **Checkout** : récupération du code depuis GitHub (branche `main`)
2. **Build** : construction de l'image Docker (`docker compose build`)
3. **Deploy** : redémarrage des conteneurs avec la nouvelle image (`docker compose up -d`)

Les données (base de données, images uploadées) sont conservées entre les déploiements grâce à des volumes Docker nommés.

Jenkins tourne sur un VPS (Ubuntu 22.04), lui-même en conteneur Docker, avec accès au socket Docker de l'hôte pour piloter le déploiement (voir la configuration du conteneur Jenkins pour le montage de `/var/run/docker.sock` et du plugin `docker compose`).

### Stratégie de branches

- `main` : version stable, déployée automatiquement en production à chaque push
- `dev` : développement des nouvelles fonctionnalités avant fusion dans `main`

## Sécurité

- Mots de passe hashés (bcrypt, via le hasher Symfony)
- Protection CSRF sur les formulaires sensibles (suppression, like, commentaires)
- Permissions par rôle (`ROLE_USER` / `ROLE_ADMIN`) contrôlées explicitement dans les contrôleurs
- API stateless sécurisée par JWT, écritures réservées aux administrateurs
- Suppression d'un compte : ses articles/commentaires restent visibles mais affichent "Utilisateur supprimé" (pas de perte de contenu, email jamais affiché publiquement — seul le pseudo l'est)