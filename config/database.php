<?php

$host = "localhost";
$database = "crudAgtech";
$user = "root";
$password = "";


try {
    global $pdo;
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'ERRO: ' . $e->getMessage();
}