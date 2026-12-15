# NODO 2 - SERVIDOR: Apache + PHP (MVC) que se conecta a PostgreSQL
FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev \
    && docker-php-ext-install pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# DocumentRoot apuntando a public/ (solo public/ queda expuesto por HTTP)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && printf 'ServerTokens Prod\nServerSignature Off\n' > /etc/apache2/conf-available/hardening.conf \
    && a2enconf hardening \
    && printf 'expose_php = Off\ndisplay_errors = Off\nlog_errors = On\n' > /usr/local/etc/php/conf.d/hardening.ini

COPY config/ /var/www/html/config/
COPY models/ /var/www/html/models/
COPY controllers/ /var/www/html/controllers/
COPY views/ /var/www/html/views/
COPY public/ /var/www/html/public/

EXPOSE 80
