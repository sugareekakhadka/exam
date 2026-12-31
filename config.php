<?php

if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1';
    $port = '3307';
} else {
    $host = 'localhost';
    $port = '3306';
}

$db = 'np03cy4a250022';
$user = 'np03cy4a250022';
$pass = '9ZUvk97JqXTZBU';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
