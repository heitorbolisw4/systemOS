FROM php:8.2-apache

# Instalar extensões necessárias para MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Ativar mod_rewrite se precisar depois
RUN a2enmod rewrite

# Copia os arquivos do projeto para o Apache
COPY src/ /var/www/html/

# Ajustar permissões (opcional, mas ajuda)
RUN chown -R www-data:www-data /var/www/html
