# Dockerfile
FROM php:8.3.23-apache

# set main params
ARG APP_ENV=dev
ENV COMPOSER_ALLOW_SUPERUSER=1
ARG XDEBUG_CONFIG=main
ENV XDEBUG_CONFIG=$XDEBUG_CONFIG

EXPOSE 80
WORKDIR /app

# check environment
RUN if [ "$APP_ENV" = "default" ]; then echo "Set APP_ENV in docker build-args like --build-arg APP_ENV=dev" && exit 2; \
    elif [ "$APP_ENV" = "dev" ]; then echo "Building development environment."; \
    elif [ "$APP_ENV" = "test" ]; then echo "Building test environment."; \
    elif [ "$APP_ENV" = "rec" ]; then echo "Building recette environment."; \
    elif [ "$APP_ENV" = "prod" ]; then echo "Building production environment."; \
    else echo "Set correct APP_ENV in docker build-args like --build-arg APP_ENV=dev. Available choices are dev,test,rec,prod." && exit 2; \
    fi

# git, unzip & zip are for composer
RUN apt-get update -qq && \
    apt-get upgrade -y && \
    apt-get install nano -y && \
    apt-get install cron -y && \
    apt-get install -qy \
    git \
    gnupg2 \
    unzip \
    libldap2-dev \
    libxml2-dev \
    libpng-dev \
    libzip-dev \
    zlib1g-dev \
    zip && \
    curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer && \
    apt-get clean && rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/*

# PHP Extensions
RUN docker-php-ext-install -j$(nproc) opcache pdo_mysql soap mysqli intl ldap gd zip
COPY docker/php/conf/php.ini /usr/local/etc/php/conf.d/app.ini

# Microsoft ODBC Driver for SQL Server Install
RUN curl https://packages.microsoft.com/keys/microsoft.asc | apt-key add -
RUN curl https://packages.microsoft.com/config/ubuntu/22.04/prod.list > /etc/apt/sources.list.d/mssql-release.list
RUN apt-get update \
    && ACCEPT_EULA=Y apt-get install -y msodbcsql17 unixodbc-dev
RUN pecl install sqlsrv
RUN pecl install pdo_sqlsrv
RUN docker-php-ext-enable sqlsrv pdo_sqlsrv

# Error in case dev/test environment
RUN if [ "$APP_ENV" = "dev" ]; then \
    echo "[Errors]" >> /usr/local/etc/php/conf.d/app.ini \
    && echo "display_errors = On" >> /usr/local/etc/php/conf.d/app.ini \
    && echo "display_startup_errors = Off" >> /usr/local/etc/php/conf.d/app.ini; \
    fi

# install Xdebug in case dev/test environment
#RUN if [ "$APP_ENV" = "dev" ]; then \
#    pecl install xdebug-3.2.1 \
#    && docker-php-ext-enable xdebug \
#    && echo "[XDEBUG]" >> /usr/local/etc/php/conf.d/app.ini \
#    && echo "xdebug.mode=off" >> /usr/local/etc/php/conf.d/app.ini \
#    && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/app.ini \
#    && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/app.ini; \
#    fi

# Declare Timezone
RUN cp /usr/share/zoneinfo/Europe/Paris /etc/localtime
RUN echo "Europe/Paris" > /etc/timezone

# Apache
COPY docker/php/errors /errors
COPY docker/php/conf/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/conf/apache.conf /etc/apache2/conf-available/z-app.conf

# APP SYMFONY
COPY symfony /app

RUN a2enmod rewrite remoteip && \
    a2enconf z-app

#CMD [ "php", "-S", "0.0.0.0:80"]
#CMD [ "cron && php", "-S", "0.0.0.0:80"]
CMD service cron start && php -S 0.0.0.0:80

