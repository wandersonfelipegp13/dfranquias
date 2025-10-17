#!/bin/sh

echo "Waiting for MySQL to start..."

while ! nc -z mysql 3306; do
    sleep 1
done

echo "MySQL started!"

echo "Creating database if it doesn't exist..."
php bin/console doctrine:database:create --if-not-exists

echo "Running Doctrine migrations..."
php bin/console doctrine:migrations:migrate --no-interaction

exec php-fpm
