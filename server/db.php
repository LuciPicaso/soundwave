<?php

$host = getenv('SOUNDWAVE_DB_HOST') ?: 'localhost';
$port = (int)(getenv('SOUNDWAVE_DB_PORT') ?: 3306);
$dbname = getenv('SOUNDWAVE_DB_NAME') ?: 'soundwave_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    http_response_code(503);
    exit('Не удалось подключиться к базе данных.');
}

