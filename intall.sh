#!/bin/bash

# Actualizar sistema
sudo apt update -y

# Instalar Apache
sudo apt install apache2 -y

# Instalar MySQL
sudo apt install mysql-server -y

# Instalar PHP
sudo apt install php libapache2-mod-php php-mysql -y

# Descargar WordPress
cd /tmp
wget https://wordpress.org/latest.tar.gz
tar -xvf latest.tar.gz

# Mover archivos
sudo cp -r wordpress/* /var/www/html/

# Permisos
sudo chown -R www-data:www-data /var/www/html/

# Reiniciar Apache
sudo systemctl restart apache2

echo "Instalación completada"