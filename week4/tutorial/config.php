<?php
if (PHP_SAPI === 'cli-server') {

    $host = '127.0.0.1;port=3307';
} else {
   
    $host = 'localhost';
}

$db = 'np03cy4a250055';
$user = 'np03cy4a250055';
$pass = 'YQQso7r9zQm24A';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";