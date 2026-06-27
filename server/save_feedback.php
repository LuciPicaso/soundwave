<?php

require_once 'db.php';
require_once 'Server.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $phone === '' || $message === '') {
    die('Ошибка: заполните все поля формы.');
}

if (mb_strlen($name) < 2) {
    die('Ошибка: имя должно содержать не менее 2 символов.');
}

if (mb_strlen($message) < 5) {
    die('Ошибка: сообщение должно содержать не менее 5 символов.');
}

$server = new Server($pdo);
$server->saveFeedback($name, $phone, $message);

echo 'Сообщение успешно отправлено.';