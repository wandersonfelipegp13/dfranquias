FROM php:8.3-fpm-alpine

RUN apk update && apk add --no-cache \
    $PHPIZE_DEPS \
    mysql-client \
    libzip-dev \
    curl

RUN docker-php-ext-install pdo pdo_mysql opcache zip

WORKDIR /var/www/html

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN rm -rf /var/cache/apk/*

WORKDIR /var/www/html

RUN apk update && apk add --no-cache nodejs npm

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

CMD ["php-fpm"] 
