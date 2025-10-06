# Dockerfile
FROM php:8.3.23-apache

# set main params
ARG APP_ENV=rec
ENV COMPOSER_ALLOW_SUPERUSER=1

EXPOSE 80 2222
WORKDIR /app

# check environment
RUN if [ "$APP_ENV" = "default" ]; then echo "Set APP_ENV in docker build-args like --build-arg APP_ENV=dev" && exit 2; \
    elif [ "$APP_ENV" = "dev" ]; then echo "Building development environment."; \
    elif [ "$APP_ENV" = "test" ]; then echo "Building test environment."; \
    elif [ "$APP_ENV" = "rec" ]; then echo "Building recette environment."; \
    elif [ "$APP_ENV" = "prod" ]; then echo "Building production environment."; \
    else echo "Set correct APP_ENV in docker build-args like --build-arg APP_ENV=dev. Available choices are dev,test,rec,prod." && exit 2; \
    fi

# Start and enable SSH
RUN apt-get update \
    && apt-get install -y --no-install-recommends dialog \
    && apt-get install -y --no-install-recommends openssh-server \
    && echo "root:Docker!" | chpasswd
COPY sshd_config /etc/ssh/

# git, unzip & zip are for composer
RUN apt-get update -qq && \
    apt-get upgrade -y && \
    apt-get install nano -y && \
    apt-get install vim -y && \
    apt-get install logrotate -y && \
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

# Declare Timezone
RUN cp /usr/share/zoneinfo/Europe/Paris /etc/localtime
RUN echo "Europe/Paris" > /etc/timezone

#COPY docker/test/checkBdd.bash /home/checkBdd.bash

# Apache
COPY docker/php/errors /errors
COPY docker/php/conf/vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php/conf/apache.conf /etc/apache2/conf-available/z-app.conf

# APP SYMFONY
COPY symfony/sf-app /app

RUN a2enmod rewrite remoteip && \
    a2enconf z-app

# Start server
RUN service cron start && service ssh start
COPY docker/entrypoint.sh ./entrypoint.sh
RUN chmod +x ./entrypoint.sh
ENTRYPOINT ["/bin/bash", "./entrypoint.sh"]