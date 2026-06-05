FROM php:7.4-apache

# Instalar extensiones necesarias para MySQL y CodeIgniter 3
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar mod_rewrite de Apache (vital para quitar el index.php en las URLs de CI3)
RUN a2enmod rewrite

# Ajustar permisos para que Apache pueda leer la carpeta src
RUN chown -R www-data:www-data /var/www/html/