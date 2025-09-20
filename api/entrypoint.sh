#!/bin/sh
set -e

echo "Esperando a MySQL en $DB_HOST:$DB_PORT..."
until php -r '
$h=getenv("DB_HOST"); $p=getenv("DB_PORT"); $dbn=getenv("DB_NAME");
$u=getenv("DB_USER"); $pw=getenv("DB_PASS");
try { new PDO("mysql:host=".$h.";port=".$p.";dbname=".$dbn, $u, $pw); echo "ok"; }
catch (Exception $e) { exit(1); }
';
do
  echo "MySQL no está listo, reintentando..."
  sleep 2
done

php -r '
$h=getenv("DB_HOST"); $p=getenv("DB_PORT"); $dbn=getenv("DB_NAME");
$u=getenv("DB_USER"); $pw=getenv("DB_PASS");
$pdo=new PDO("mysql:host=".$h.";port=".$p, $u, $pw, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec("CREATE DATABASE IF NOT EXISTS `".$dbn."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
'

php -f /var/www/html/migrations/init.php
php -f /var/www/html/migrations/seed.php

exec apache2-foreground
