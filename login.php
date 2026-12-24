<?php
require_once __DIR__ . '/server/auth.php';
require_once __DIR__ . '/server/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkToken();
    $login = trim(field('login'));
    $query = $pdo->prepare('SELECT id_users, password FROM users WHERE login = ?');
    $query->execute([$login]);
    $row = $query->fetch(PDO::FETCH_ASSOC);
    if ($row && password_verify(field('password'), $row['password'])) {
        session_regenerate_id(true);
        $_SESSION = ['uid' => (int)$row['id_users']];
        header('Location: account.php', true, 303);
        exit;
    }
    $_SESSION['errors'] = ['Неверный логин или пароль.'];
    $_SESSION['old'] = ['login' => $login];
}
$register = false;
require __DIR__ . '/server/auth_form.php';
