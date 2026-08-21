FROM php:8.5.9-apache@sha256:0b69594dd09a95f41b262a4fc03acc03da5b1ceda01dd33876f5226e90e19750

# Install system dependencies and PHP extensions in one layer to reduce image size
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd mysqli pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache modules used by the site's .htaccess and local dev response rewriting.
COPY docker/apache/local-url-rewrite.conf /etc/apache2/conf-available/local-url-rewrite.conf

RUN a2enmod rewrite headers deflate expires substitute \
    && printf '%s\n' \
    '<Directory /var/www/html>' \
    '    AllowOverride All' \
    '</Directory>' \
    > /etc/apache2/conf-available/local-dev.conf \
    && a2enconf local-dev local-url-rewrite

# Set working directory
WORKDIR /var/www/html

# Expose port 80
EXPOSE 80
