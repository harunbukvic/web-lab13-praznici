FROM php:8.3-apache

# Composer downloads the packages as zip files
RUN apt-get update && apt-get install -y --no-install-recommends unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Only public/ is reachable from the web
RUN sed -ri 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#' /etc/apache2/sites-available/000-default.conf

# Railway and Render tell the container which port to use in $PORT.
# mod_php needs exactly one Apache MPM (prefork), so the others are turned off first.
ENV PORT=8080
EXPOSE 8080
CMD ["sh", "-c", "a2dismod -f mpm_event mpm_worker >/dev/null 2>&1; a2enmod mpm_prefork >/dev/null; sed -ri \"s/^Listen [0-9]+/Listen $PORT/\" /etc/apache2/ports.conf; sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:$PORT>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
