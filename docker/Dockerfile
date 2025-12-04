# Utiliser l'image officielle de PHP avec Apache
FROM php:8.0-apache

# Installer PDO et les extensions nécessaires pour MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Activer le module Apache rewrite pour les URL conviviales
RUN a2enmod rewrite

# Copier la configuration Apache dans le conteneur
COPY /docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Copier tout le code source (parent de celui courant) dans le dossier /var/www/html
COPY . /var/www/html

# Changer le propriétaire du dossier /var/www/html afin que Apache puisse y accéder
RUN chown -R www-data:www-data /var/www/html

# Exposer le port 80 pour l'accès web
EXPOSE 80

# Assurer que Apache tourne en mode non privilégié pour plus de sécurité
USER www-data

# Lancer Apache en mode foreground
CMD ["apache2-foreground"]
