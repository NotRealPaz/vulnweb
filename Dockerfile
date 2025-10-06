FROM php:8.1-apache

# Install mysqli extension
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite (optional, but useful)
RUN a2enmod rewrite

# Restart Apache
RUN service apache2 restart || true