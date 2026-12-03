FROM php:8.2-apache

# Extensions nécessaires pour se connecter à MySQL (Exercice 2 - CSRL)
RUN docker-php-ext-install mysqli pdo pdo_mysql

RUN a2enmod rewrite
