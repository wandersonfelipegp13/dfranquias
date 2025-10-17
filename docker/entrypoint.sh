#!/bin/sh

echo "Waiting for MySQL to start..."

while ! nc -z mysql 3306; do
    sleep 1
done

echo "MySQL started!"

cd /var/www/html

# Instalação das dependências PHP (se a pasta vendor não existir)
if [ ! -d "vendor" ]; then
    echo "Installing PHP dependencies (Composer)..."
    composer install --prefer-dist --no-progress --no-interaction
    
    # Se você teve problemas com versões, pode usar o 'update --lock' aqui
    # composer update --lock 
fi

# Instalação das dependências Front-end (Node/NPM)
if [ -f "package.json" ]; then
    echo "Installing Node dependencies (NPM)..."
    npm install
fi

# Construção dos assets Webpack Encore (modo desenvolvimento)
echo "Building front-end assets (npm run dev)..."
npm run dev

chown -R www-data:www-data var public/uploads

echo "Creating database if it doesn't exist..."
php bin/console doctrine:database:create --if-not-exists

echo "Running Doctrine migrations..."
php bin/console doctrine:migrations:migrate --no-interaction

exec php-fpm
