FROM dunglas/frankenphp:1-php8.5

# unzip: used by Composer.
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && install-php-extensions pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# The health check that comes with the image does not work with these commands.
HEALTHCHECK NONE

CMD ["frankenphp", "php-server", "--listen", ":8000", "--root", "public/"]
