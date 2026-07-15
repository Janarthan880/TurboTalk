#!/bin/sh
set -e

echo "Attente de la base de données MySQL..."
until php -r "new PDO('mysql:host=mysql;port=3306', getenv('DB_USER') ?: 'root', getenv('DB_PASSWORD') ?: 'root');" 2>/dev/null; do
    sleep 2
done
echo "MySQL est prêt."

# Crée la base si elle n'existe pas encore, puis applique toutes les migrations
php bin/console doctrine:database:create --if-not-exists --no-interaction
php bin/console doctrine:migrations:migrate --no-interaction

exec "$@"
