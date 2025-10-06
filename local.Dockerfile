# Dockerfile
FROM php:8.3.23-apache

# set main params
ARG APP_ENV=dev
ENV COMPOSER_ALLOW_SUPERUSER=1

# set xdebug params
ENV XDEBUG_MODE=debug
ENV XDEBUG_CONFIG="remote_host=host.docker.internal"
ENV PHP_IDE_CONFIG="serverName=docker"

EXPOSE 80
WORKDIR /app/symfony/sf-app

# check environment
RUN if [ "$APP_ENV" = "default" ]; then echo "Set APP_ENV in docker build-args like --build-arg APP_ENV=dev" && exit 2; \
    elif [ "$APP_ENV" = "dev" ]; then echo "Building development environment."; \
    elif [ "$APP_ENV" = "test" ]; then echo "Building test environment."; \
    elif [ "$APP_ENV" = "rec" ]; then echo "Building recette environment."; \
    elif [ "$APP_ENV" = "prod" ]; then echo "Building production environment."; \
    else echo "Set correct APP_ENV in docker build-args like --build-arg APP_ENV=dev. Available choices are dev,test,rec,prod." && exit 2; \
    fi

# Dépendances système + Composer
RUN apt-get update -qq && \
    apt-get upgrade -y && \
    apt-get install -y \
    nano \
    cron \
    git \
    gnupg2 \
    unzip \
    zip \
    ca-certificates \
    libicu-dev \
    libonig-dev \
    libzip-dev \
    zlib1g-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libxml2-dev \
    libldap2-dev \
    libsasl2-dev \
    pkg-config \
 && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
 && apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# PHP Extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) \
    opcache \
    pdo_mysql \
    soap \
    mysqli \
    intl \
    ldap \
    gd \
    zip
COPY docker/php/conf/php.ini /usr/local/etc/php/conf.d/app.ini

# Microsoft ODBC Driver for SQL Server + PHP extensions
RUN curl -sSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor > /usr/share/keyrings/microsoft.gpg \
 && echo "deb [arch=amd64 signed-by=/usr/share/keyrings/microsoft.gpg] https://packages.microsoft.com/ubuntu/22.04/prod jammy main" > /etc/apt/sources.list.d/mssql-release.list \
 && apt-get update \
 && ACCEPT_EULA=Y apt-get install -y msodbcsql17 unixodbc-dev \
 && pecl install sqlsrv pdo_sqlsrv \
 && docker-php-ext-enable sqlsrv pdo_sqlsrv

# Error in case dev/test environment
RUN if [ "$APP_ENV" = "dev" ]; then \
    echo "[Errors]" >> /usr/local/etc/php/conf.d/app.ini \
    && echo "display_errors = On" >> /usr/local/etc/php/conf.d/app.ini \
    && echo "display_startup_errors = Off" >> /usr/local/etc/php/conf.d/app.ini; \
    fi

RUN if [ "$APP_ENV" = "dev" ]; then \
    pecl install xdebug \
    && docker-php-ext-enable xdebug; \
    fi
COPY docker/php/conf/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini

# Declare Timezone
RUN cp /usr/share/zoneinfo/Europe/Paris /etc/localtime \
 && echo "Europe/Paris" > /etc/timezone

# Apache
COPY docker/php/errors /errors
COPY docker/php/conf/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/conf/apache.conf /etc/apache2/conf-available/z-app.conf

# APP SYMFONY
COPY symfony /app/symfony/sf-app

# Active les modules Apache nécessaires
RUN a2enmod rewrite remoteip && \
    a2enconf z-app

# Utilise Apache pour servir Symfony
CMD ["apache2-foreground"]
