<?php

require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../registration.php');
    exit;
}

$phone = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');
$passwordRepeat = trim($_POST['password_repeat'] ?? '');

if ($phone === '' || $password === '' || $passwordRepeat === '') {
    die('Ошибка: заполните все поля формы.');
}

if (mb_strlen($phone) < 6) {
    die('Ошибка: номер телефона указан некорректно.');
}

if (mb_strlen($password) < 6) {
    die('Ошибка: пароль должен содержать не менее 6 символов.');
}

if ($password !== $passwordRepeat) {
    die('Ошибка: пароли не совпадают.');
}

$checkQuery = "SELECT id_users FROM users WHERE phone = :phone";
$checkStatement = $pdo->prepare($checkQuery);
$checkStatement->execute([
    'phone' => $phone
]);

if ($checkStatement->fetch()) {
    die('Ошибка: пользователь с таким номером уже существует.');
}

$userAccessRightId = 2;
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$insertQuery = "
    INSERT INTO users (id_access_rights, phone, password)
    VALUES (:id_access_rights, :phone, :password)
";

$insertStatement = $pdo->prepare($insertQuery);
$insertStatement->execute([
    'id_access_rights' => $userAccessRightId,
    'phone' => $phone,
    'password' => $passwordHash
]);

echo 'Пользователь успешно зарегистрирован.';