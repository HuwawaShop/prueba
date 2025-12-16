FROM php:8.2-cli

# Dependencias
RUN set -eux; \
    apt-get update; \
    apt-get install -y --no-install-recommends \
      ca-certificates \
      curl \
      gnupg2 \
      apt-transport-https \
      git \
      unzip \
      zip \
      libpng-dev \
      libxml2-dev \
      libonig-dev \
      libjpeg62-turbo-dev \
      libfreetype6-dev \
      libzip-dev \
      libicu-dev \
      unixodbc-dev \
    ; \
    rm -rf /var/lib/apt/lists/*

# Microsoft + msodbcsql18
RUN set -eux; \
    arch="$(dpkg --print-architecture)"; \
    curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor > /usr/share/keyrings/microsoft-prod.gpg; \
    echo "deb [arch=${arch} signed-by=/usr/share/keyrings/microsoft-prod.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" > /etc/apt/sources.list.d/microsoft-prod.list; \
    apt-get update; \
    ACCEPT_EULA=Y apt-get install -y --no-install-recommends msodbcsql18; \
    rm -rf /var/lib/apt/lists/*

# Extensiones PHP
RUN set -eux; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
      pdo_mysql \
      mbstring \
      exif \
      pcntl \
      bcmath \
      zip \
      intl \
      gd \
    ;

# SQLSRV / PDO_SQLSRV
RUN set -eux; \
    pecl install sqlsrv pdo_sqlsrv; \
    docker-php-ext-enable sqlsrv pdo_sqlsrv

RUN set -eux; \
  php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"; \
  php composer-setup.php --install-dir=/usr/local/bin --filename=composer; \
  rm -f composer-setup.php; \
  composer --version

WORKDIR /var/www/html

COPY .env /var/www/html/

RUN set -eux; \
    { \
      echo "memory_limit=512M"; \
      echo "max_execution_time=120"; \
    } > /usr/local/etc/php/conf.d/99-custom.ini

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8090"]

