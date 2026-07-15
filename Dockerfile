FROM php:8.1-apache

# Extensions PHP nécessaires au projet (pdo_mysql pour la base de données,
# intl recommandé par Symfony, zip/gd utiles pour composer et les images).
RUN apt-get update && apt-get install -y \
        libzip-dev \
        libicu-dev \
        libpng-dev \
        git \
        unzip \
    && docker-php-ext-install pdo_mysql intl zip gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Apache : servir le projet depuis public/, activer les URL propres de Symfony
RUN a2enmod rewrite

# Configuration explicite (plus fiable qu'un .htaccess, qui peut parfois
# disparaître selon l'environnement/OS) : toute URL est envoyée à index.php.
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf

# Composer (copié directement depuis son image officielle, pas besoin de l'installer à la main)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-interaction --prefer-dist

COPY . .

RUN composer dump-autoload --optimize \
    && mkdir -p var/cache var/log public/uploads/articles \
    && chown -R www-data:www-data var public/uploads

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
