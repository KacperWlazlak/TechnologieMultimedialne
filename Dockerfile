FROM php:8.3-apache

# Instalacja rozszerzenia MySQL
RUN docker-php-ext-install mysqli

# Konfiguracja Apache
RUN a2dismod mpm_event mpm_worker \
    && a2enmod mpm_prefork

# Kopiowanie plików aplikacji
COPY . /var/www/html/

# Uprawnienia do katalogów awatarów
RUN mkdir -p /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads \
    && chown -R www-data:www-data \
    /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads \
    && chmod 775 \
    /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads

# Obsługa błędów PHP
RUN printf "display_errors=Off\nlog_errors=On\n" \
    > /usr/local/etc/php/conf.d/errors.ini

# Port Apache
EXPOSE 80

# Uruchomienie Apache
CMD ["sh", "-c", "a2dismod mpm_event mpm_worker && a2enmod mpm_prefork && exec apache2-foreground"]