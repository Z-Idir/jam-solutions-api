# Use official PHP Apache image (with mod_php)
FROM php:8.2-apache

# Enable Apache mod_rewrite if needed (useful for pretty URLs)
RUN a2enmod rewrite

# Copy your app files into the Apache root dir
COPY ./ /var/www/html/

# Optional: change ownership if permissions are weird
RUN chown -R www-data:www-data /var/www/html

# Optional: configure apache settings (if you need custom .conf)
# COPY apache-config.conf /etc/apache2/sites-available/000-default.conf

# Expose port 80
EXPOSE 80
