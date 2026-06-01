<?php
try {
    $pdo = new PDO("mysql:host=127.0.1.31;port=3306;dbname=grass_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных: ' . $e->getMessage());
}
session_start();
