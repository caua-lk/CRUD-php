<?php
$host = "localhost";
$bank = "banklá";
$user = "user";
$password = "12345678";
$charset = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$bank;charset=$charset";
$pdo = new PDO($dsn, $user, $password, [
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);