<?php
require_once __DIR__ . '/auth.php';
checkToken();
require_once __DIR__ . '/db.php';

$login = trim(field('login'));
$name = trim(field('full_name'));
$email = trim(field('email'));
$phone = preg_replace('/[\s()-]/', '', field('phone'));
$password = field('password');
$errors = [];
if (!preg_match('/^[a-zA-Z0-9_.-]{3,32}$/D', $login)) {
    $errors[] = 'Логин должен содержать от 3 до 32 латинских букв, цифр или знаков . _ -';
}
if (mb_strlen($name) > 150 || !preg_match("/^\p{L}+(?:[- '’]+\p{L}+)*$/uD", $name)) {
    $errors[] = 'Введите ФИО буквами, до 150 символов.';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Проверьте адрес электронной почты.';
}
if (!preg_match('/^\+?[0-9]{10,15}$/D', $phone)) {
    $errors[] = 'В телефоне должно быть от 10 до 15 цифр.';
}
if (mb_strlen(trim($password)) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
    $errors[] = 'Пароль должен содержать от 8 символов и занимать до 72 байт.';
}
if ($password !== field('password_repeat')) {
    $errors[] = 'Пароли не совпадают.';
}
if (!$errors) {
    try {
        $insert = $pdo->prepare("INSERT INTO users (id_access_rights, login, full_name, phone, email, password)
            VALUES ((SELECT id_access_rights FROM access_rights WHERE name = 'USER'), ?, ?, ?, ?, ?)");
        $insert->execute([$login, $name, $phone, $email, password_hash($password, PASSWORD_DEFAULT)]);
        $_SESSION['notice'] = 'Регистрация завершена. Войдите в аккаунт.';
        header('Location: ../login.php', true, 303);
        exit;
    } catch (PDOException $error) {
        $errors[] = ($error->errorInfo[1] ?? null) === 1062
            ? 'Логин или телефон уже используется.'
            : 'Не удалось создать аккаунт. Попробуйте позже.';
    }
}
$_SESSION['errors'] = $errors;
$_SESSION['old'] = compact('login', 'email', 'phone') + ['full_name' => $name];
header('Location: ../registration.php', true, 303);
