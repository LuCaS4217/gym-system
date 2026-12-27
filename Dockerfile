# Gym System: PHP 8.2 + Apache, with the Postgres (pdo_pgsql) and MySQL (pdo_mysql) drivers.
# Cloudflare Containers builds this image when you run `npx wrangler deploy`.
FROM php:8.2-apache

RUN apt-get update \
 && apt-get install -y --no-install-recommends libpq-dev \
 && docker-php-ext-install pdo_pgsql pdo_mysql \
 && rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/gym.ini

COPY index.php /var/www/html/
COPY css       /var/www/html/css
COPY js        /var/www/html/js
COPY images    /var/www/html/images
COPY pages     /var/www/html/pages
COPY functions /var/www/html/functions

# Apache must be able to write uploaded timetable images
RUN chown -R www-data:www-data /var/www/html/images

EXPOSE 80
