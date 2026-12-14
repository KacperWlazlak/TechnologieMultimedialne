FROM php:8.3-apache

# Instalacja rozszerzenia MySQL
RUN docker-php-ext-install mysqli

# Konfiguracja Apache
RUN a2dismod mpm_event mpm_worker \
    && a2enmod mpm_prefork

# Kopiowanie aplikacji
COPY . /var/www/html/

# Uprawnienia do katalogow awatarow
RUN mkdir -p /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads \
    /var/www/html/z5/uploads \
    && chown -R www-data:www-data \
    /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads \
    /var/www/html/z5/uploads \
    && chmod 775 \
    /var/www/html/z2/uploads \
    /var/www/html/z3/uploads \
    /var/www/html/z4/uploads \
    /var/www/html/z5/uploads

# Prywatna przestrzen dyskowa MyCloud
RUN mkdir -p /var/lib/mycloud \
    && chown www-data:www-data /var/lib/mycloud \
    && chmod 750 /var/lib/mycloud

# Konfiguracja PHP
RUN printf "display_errors=Off\n\
log_errors=On\n\
upload_max_filesize=256M\n\
post_max_size=270M\n\
max_execution_time=300\n\
max_input_time=300\n" \
    > /usr/local/etc/php/conf.d/mycloud.ini

EXPOSE 80

# Uruchomienie Apache i konfiguracja uprawnien wolumenu
CMD ["sh", "-c", "mkdir -p /var/lib/mycloud && chown www-data:www-data /var/lib/mycloud && chmod 750 /var/lib/mycloud && a2dismod mpm_event mpm_worker && a2enmod mpm_prefork && exec apache2-foreground"]
